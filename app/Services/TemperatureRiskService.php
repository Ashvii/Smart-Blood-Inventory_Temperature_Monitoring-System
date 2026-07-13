<?php

namespace App\Services;

use App\Models\Refrigerator;
use App\Models\TemperatureLog;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class TemperatureRiskService
{
    public function __construct(
        protected CacheInvalidationService $cacheInvalidation,
    ) {}

    /**
     * Calculate daily risk analytics for a refrigerator using SQL aggregates.
     *
     * Risk % = (Unsafe Minutes / Total Minutes) × 100
     * Unsafe = outside 2°C–6°C safe range (each log = 1 minute).
     */
    public function analyze(Refrigerator $refrigerator, ?Carbon $date = null): array
    {
        $date = ($date ?? now())->copy()->startOfDay();
        $dateKey = $date->toDateString();
        $cacheKey = $this->cacheInvalidation->riskKey($refrigerator->id, $dateKey);

        return Cache::remember($cacheKey, 60, function () use ($refrigerator, $date, $dateKey) {
            $start = $date->copy()->startOfDay();
            $end = $date->copy()->endOfDay();

            $stats = $this->aggregateQuery($refrigerator->id, $start, $end)->first();

            return $this->formatSummary($stats, $dateKey);
        });
    }

    public function analyzeRange(Refrigerator $refrigerator, Carbon $from, Carbon $to): array
    {
        $start = $from->copy()->startOfDay();
        $end = $to->copy()->endOfDay();
        $dayExpression = $this->dateExpression('recorded_at');

        $rows = $this->aggregateQuery($refrigerator->id, $start, $end)
            ->addSelect(DB::raw("{$dayExpression} as day"))
            ->groupBy(DB::raw($dayExpression))
            ->orderBy('day')
            ->get()
            ->keyBy('day');

        $daily = [];
        foreach (CarbonPeriod::create($from->copy()->startOfDay(), $to->copy()->startOfDay()) as $day) {
            $key = $day->toDateString();
            $daily[] = $this->formatSummary($rows->get($key), $key);
        }

        $overall = $this->aggregateQuery($refrigerator->id, $start, $end)->first();

        return [
            'refrigerator_id' => $refrigerator->id,
            'from' => $from->toDateString(),
            'to' => $to->toDateString(),
            'daily' => $daily,
            'overall' => $this->formatSummary($overall, null),
        ];
    }

    protected function aggregateQuery(int $refrigeratorId, Carbon $start, Carbon $end)
    {
        return TemperatureLog::query()
            ->where('refrigerator_id', $refrigeratorId)
            ->whereBetween('recorded_at', [$start, $end])
            ->selectRaw('
                COUNT(*) as total_minutes,
                AVG(temperature) as daily_average_temperature,
                MAX(temperature) as highest_temperature,
                MIN(temperature) as lowest_temperature,
                SUM(CASE WHEN temperature < 2 OR temperature > 6 THEN 1 ELSE 0 END) as unsafe_minutes,
                SUM(CASE WHEN temperature < 2 OR (temperature > 6 AND temperature <= 8) THEN 1 ELSE 0 END) as warning_minutes,
                SUM(CASE WHEN temperature > 8 THEN 1 ELSE 0 END) as critical_minutes
            ');
    }

    protected function formatSummary(mixed $stats, ?string $date): array
    {
        $totalMinutes = (int) ($stats->total_minutes ?? 0);
        $unsafeMinutes = (int) ($stats->unsafe_minutes ?? 0);
        $warningMinutes = (int) ($stats->warning_minutes ?? 0);
        $criticalMinutes = (int) ($stats->critical_minutes ?? 0);

        $riskPercentage = $totalMinutes > 0
            ? round(($unsafeMinutes / $totalMinutes) * 100, 2)
            : 0.0;

        return [
            'date' => $date,
            'total_minutes' => $totalMinutes,
            'unsafe_minutes' => $unsafeMinutes,
            'warning_minutes' => $warningMinutes,
            'critical_minutes' => $criticalMinutes,
            'daily_average_temperature' => $totalMinutes > 0
                ? round((float) $stats->daily_average_temperature, 2)
                : null,
            'highest_temperature' => $totalMinutes > 0
                ? round((float) $stats->highest_temperature, 2)
                : null,
            'lowest_temperature' => $totalMinutes > 0
                ? round((float) $stats->lowest_temperature, 2)
                : null,
            'risk_percentage' => $riskPercentage,
            'health_score' => round(max(0, 100 - $riskPercentage), 2),
        ];
    }

    protected function dateExpression(string $column): string
    {
        return DB::connection()->getDriverName() === 'sqlite'
            ? "date({$column})"
            : "DATE({$column})";
    }
}
