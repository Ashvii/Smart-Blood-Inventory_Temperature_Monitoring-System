<?php

namespace Tests\Unit;

use App\Enums\AlertSeverity;
use App\Enums\AlertType;
use App\Jobs\ProcessCriticalAlertJob;
use App\Models\Alert;
use App\Models\Refrigerator;
use App\Models\TemperatureLog;
use App\Services\AlertDetectionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Bus;
use Tests\TestCase;

class AlertDetectionServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_dispatches_job_after_ten_minute_critical_streak(): void
    {
        Bus::fake([ProcessCriticalAlertJob::class]);

        $fridge = Refrigerator::factory()->create();
        $base = now()->startOfMinute()->subMinutes(12);

        for ($i = 0; $i < 12; $i++) {
            TemperatureLog::factory()->critical()->create([
                'refrigerator_id' => $fridge->id,
                'recorded_at' => $base->copy()->addMinutes($i),
            ]);
        }

        app(AlertDetectionService::class)->evaluate($fridge);

        Bus::assertDispatched(ProcessCriticalAlertJob::class, function (ProcessCriticalAlertJob $job) use ($fridge) {
            return $job->refrigeratorId === $fridge->id
                && $job->durationMinutes >= AlertDetectionService::CRITICAL_STREAK_MINUTES;
        });
    }

    public function test_does_not_dispatch_when_streak_is_broken(): void
    {
        Bus::fake([ProcessCriticalAlertJob::class]);

        $fridge = Refrigerator::factory()->create();
        $base = now()->startOfMinute()->subMinutes(12);

        for ($i = 0; $i < 12; $i++) {
            TemperatureLog::factory()->create([
                'refrigerator_id' => $fridge->id,
                'temperature' => $i === 5 ? 4.5 : 9.0,
                'recorded_at' => $base->copy()->addMinutes($i),
            ]);
        }

        app(AlertDetectionService::class)->evaluate($fridge);

        Bus::assertNotDispatched(ProcessCriticalAlertJob::class);
    }

    public function test_skips_when_unresolved_critical_alert_already_open(): void
    {
        Bus::fake([ProcessCriticalAlertJob::class]);

        $fridge = Refrigerator::factory()->create();
        Alert::factory()->unresolved()->create([
            'refrigerator_id' => $fridge->id,
            'type' => AlertType::Temperature,
            'severity' => AlertSeverity::Critical,
            'started_at' => now()->subHour(),
        ]);

        $base = now()->startOfMinute()->subMinutes(12);
        for ($i = 0; $i < 12; $i++) {
            TemperatureLog::factory()->critical()->create([
                'refrigerator_id' => $fridge->id,
                'recorded_at' => $base->copy()->addMinutes($i),
            ]);
        }

        app(AlertDetectionService::class)->evaluate($fridge);

        Bus::assertNotDispatched(ProcessCriticalAlertJob::class);
    }
}
