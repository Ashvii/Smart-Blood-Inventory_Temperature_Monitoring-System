<?php

namespace Tests\Unit;

use App\Models\Refrigerator;
use App\Models\TemperatureLog;
use App\Services\TemperatureRiskService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TemperatureRiskServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_risk_percentage_and_health_score_math(): void
    {
        $fridge = Refrigerator::factory()->create();
        $day = now()->startOfDay();

        // 6 safe + 3 unsafe (2 warning + 1 critical) => risk = 3/10 * 100 = 30
        foreach ([4.0, 4.5, 5.0, 3.5, 5.5, 4.2, 7.0, 7.5, 9.0, 3.0] as $i => $temp) {
            TemperatureLog::factory()->create([
                'refrigerator_id' => $fridge->id,
                'temperature' => $temp,
                'recorded_at' => $day->copy()->addMinutes($i),
            ]);
        }

        $summary = app(TemperatureRiskService::class)->analyze($fridge, $day);

        $this->assertSame(10, $summary['total_minutes']);
        $this->assertSame(3, $summary['unsafe_minutes']);
        $this->assertSame(2, $summary['warning_minutes']);
        $this->assertSame(1, $summary['critical_minutes']);
        $this->assertSame(30.0, $summary['risk_percentage']);
        $this->assertSame(70.0, $summary['health_score']);
        $this->assertSame(9.0, $summary['highest_temperature']);
        $this->assertSame(3.0, $summary['lowest_temperature']);
    }

    public function test_empty_day_returns_zero_risk(): void
    {
        $fridge = Refrigerator::factory()->create();

        $summary = app(TemperatureRiskService::class)->analyze($fridge, now());

        $this->assertSame(0, $summary['total_minutes']);
        $this->assertSame(0.0, $summary['risk_percentage']);
        $this->assertSame(100.0, $summary['health_score']);
        $this->assertNull($summary['daily_average_temperature']);
    }
}
