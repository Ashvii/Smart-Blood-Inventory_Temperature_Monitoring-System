<?php

namespace App\Services;

use App\Enums\AlertSeverity;
use App\Enums\AlertType;
use App\Enums\TemperatureStatus;
use App\Jobs\ProcessCriticalAlertJob;
use App\Models\Alert;
use App\Models\Refrigerator;
use App\Models\TemperatureLog;
use Illuminate\Support\Carbon;

class AlertDetectionService
{
    public const CRITICAL_STREAK_MINUTES = 10;

    public function evaluate(Refrigerator $refrigerator): void
    {
        $recentLogs = TemperatureLog::query()
            ->where('refrigerator_id', $refrigerator->id)
            ->orderByDesc('recorded_at')
            ->limit(30)
            ->get(['id', 'temperature', 'recorded_at']);

        if ($recentLogs->isEmpty()) {
            return;
        }

        $streak = collect();
        $previous = null;

        foreach ($recentLogs as $log) {
            $isCritical = TemperatureStatus::fromTemperature((float) $log->temperature)->isCritical();

            if (! $isCritical) {
                break;
            }

            if ($previous !== null) {
                $gap = abs(Carbon::parse($previous->recorded_at)->diffInMinutes(Carbon::parse($log->recorded_at)));
                if ($gap > 2) {
                    break;
                }
            }

            $streak->push($log);
            $previous = $log;
        }

        if ($streak->count() < self::CRITICAL_STREAK_MINUTES) {
            return;
        }

        $alreadyOpen = Alert::query()
            ->where('refrigerator_id', $refrigerator->id)
            ->where('type', AlertType::Temperature)
            ->where('severity', AlertSeverity::Critical)
            ->unresolved()
            ->where('started_at', '>=', now()->subHours(2))
            ->exists();

        if ($alreadyOpen) {
            return;
        }

        $ordered = $streak->sortBy('recorded_at')->values();

        ProcessCriticalAlertJob::dispatch(
            $refrigerator->id,
            (float) $ordered->last()->temperature,
            Carbon::parse($ordered->first()->recorded_at)->toIso8601String(),
            Carbon::parse($ordered->last()->recorded_at)->toIso8601String(),
            $ordered->count(),
        );
    }
}
