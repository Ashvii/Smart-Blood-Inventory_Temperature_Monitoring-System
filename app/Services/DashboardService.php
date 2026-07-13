<?php

namespace App\Services;

use App\Enums\BloodBagStatus;
use App\Models\Alert;
use App\Models\BloodBag;
use App\Models\Refrigerator;
use App\Models\TemperatureLog;
use App\Models\User;
use Illuminate\Support\Facades\Cache;

class DashboardService
{
    public function __construct(
        protected TemperatureRiskService $temperatureRiskService,
        protected BloodExpiryService $bloodExpiryService,
        protected CacheInvalidationService $cacheInvalidation,
    ) {}

    public function getOverview(User $user): array
    {
        $cacheKey = $this->cacheInvalidation->dashboardKey($user->id);

        return Cache::remember($cacheKey, 60, function () use ($user) {
            $bankIds = $user->accessibleBloodBankIds();

            $refrigeratorQuery = Refrigerator::query()
                ->when(! $user->isAdmin(), fn ($q) => $q->whereIn('blood_bank_id', $bankIds));

            $activeRefrigerators = (clone $refrigeratorQuery)->where('is_active', true)->count();
            $refrigeratorIds = (clone $refrigeratorQuery)->pluck('id');

            $bagQuery = BloodBag::query()
                ->whereIn('refrigerator_id', $refrigeratorIds);

            $totalBags = (clone $bagQuery)->count();
            $expiredBags = (clone $bagQuery)->alreadyExpired()->count();

            $availableByGroup = (clone $bagQuery)
                ->where('status', BloodBagStatus::Available)
                ->selectRaw('blood_group, COUNT(*) as total, SUM(quantity_ml) as total_ml')
                ->groupBy('blood_group')
                ->orderBy('blood_group')
                ->get()
                ->map(fn ($row) => [
                    'blood_group' => $row->blood_group,
                    'count' => (int) $row->total,
                    'total_ml' => (int) $row->total_ml,
                ])
                ->values();

            $todayStart = now()->startOfDay();
            $todayEnd = now()->endOfDay();

            $todayAvg = TemperatureLog::query()
                ->whereIn('refrigerator_id', $refrigeratorIds)
                ->whereBetween('recorded_at', [$todayStart, $todayEnd])
                ->avg('temperature');

            $criticalAlerts = Alert::query()
                ->with(['refrigerator.bloodBank'])
                ->whereIn('refrigerator_id', $refrigeratorIds)
                ->critical()
                ->unresolved()
                ->latest('started_at')
                ->limit(20)
                ->get();

            $healthScores = Refrigerator::query()
                ->whereIn('id', $refrigeratorIds)
                ->where('is_active', true)
                ->withCount([
                    'bloodBags',
                    'temperatureLogs as today_logs_count' => fn ($q) => $q->whereBetween('recorded_at', [$todayStart, $todayEnd]),
                    'alerts as open_critical_alerts_count' => fn ($q) => $q->critical()->unresolved(),
                ])
                ->with(['latestTemperatureLog', 'bloodBank'])
                ->whereHas('temperatureLogs', fn ($q) => $q->whereBetween('recorded_at', [$todayStart, $todayEnd]))
                ->get()
                ->map(function (Refrigerator $fridge) {
                    $analysis = $this->temperatureRiskService->analyze($fridge, now());

                    return [
                        'refrigerator_id' => $fridge->id,
                        'name' => $fridge->name,
                        'code' => $fridge->code,
                        'blood_bank' => $fridge->bloodBank?->name,
                        'current_status' => $fridge->current_status,
                        'health_score' => $analysis['health_score'],
                        'risk_percentage' => $analysis['risk_percentage'],
                        'blood_bags_count' => $fridge->blood_bags_count,
                        'today_logs_count' => $fridge->today_logs_count,
                        'open_critical_alerts_count' => $fridge->open_critical_alerts_count,
                    ];
                });

            $overallHealth = $healthScores->avg('health_score');

            return [
                'total_blood_bags' => $totalBags,
                'available_stock_by_blood_group' => $availableByGroup,
                'refrigerator_health_score' => $overallHealth !== null ? round((float) $overallHealth, 2) : null,
                'refrigerator_health_breakdown' => $healthScores->values(),
                'critical_temperature_alerts' => $criticalAlerts,
                'average_temperature_today' => $todayAvg !== null ? round((float) $todayAvg, 2) : null,
                'total_expired_bags' => $expiredBags,
                'active_refrigerators' => $activeRefrigerators,
                'near_risk_inventory' => $this->bloodExpiryService->nearRiskPercentage($user),
            ];
        });
    }

    public function clearCacheForUser(User $user): void
    {
        $this->cacheInvalidation->forgetDashboardForUser($user->id);
    }

    /**
     * Near real-time dashboard snapshot for live polling clients.
     */
    public function getLiveSnapshot(User $user): array
    {
        $bankIds = $user->accessibleBloodBankIds();
        $refrigeratorIds = Refrigerator::query()
            ->when(! $user->isAdmin(), fn ($q) => $q->whereIn('blood_bank_id', $bankIds))
            ->pluck('id');

        $latestTemperatures = TemperatureLog::query()
            ->with(['refrigerator:id,name,code,blood_bank_id'])
            ->whereIn('refrigerator_id', $refrigeratorIds)
            ->latest('recorded_at')
            ->limit(12)
            ->get(['id', 'refrigerator_id', 'temperature', 'recorded_at'])
            ->map(fn (TemperatureLog $log) => [
                'id' => $log->id,
                'refrigerator_id' => $log->refrigerator_id,
                'refrigerator' => $log->refrigerator?->code,
                'temperature' => $log->temperature,
                'status' => $log->status,
                'recorded_at' => $log->recorded_at?->toIso8601String(),
            ])
            ->values();

        $unresolvedAlerts = Alert::query()
            ->with(['refrigerator:id,name,code'])
            ->whereIn('refrigerator_id', $refrigeratorIds)
            ->unresolved()
            ->latest('started_at')
            ->limit(10)
            ->get()
            ->map(fn (Alert $alert) => [
                'id' => $alert->id,
                'severity' => $alert->severity?->value,
                'message' => $alert->message,
                'refrigerator' => $alert->refrigerator?->code,
                'trigger_temperature' => $alert->trigger_temperature,
                'started_at' => $alert->started_at?->toIso8601String(),
            ])
            ->values();

        return [
            'server_time' => now()->toIso8601String(),
            'revision' => $this->cacheInvalidation->currentRevision(),
            'overview' => $this->getOverview($user),
            'latest_temperatures' => $latestTemperatures,
            'unresolved_alerts' => $unresolvedAlerts,
            'unresolved_alert_count' => Alert::query()
                ->whereIn('refrigerator_id', $refrigeratorIds)
                ->unresolved()
                ->count(),
        ];
    }
}
