<?php

namespace Tests\Feature;

use App\Enums\AlertSeverity;
use App\Models\Alert;
use App\Models\TemperatureLog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesInventoryFixtures;
use Tests\TestCase;

class TemperatureLogApiTest extends TestCase
{
    use CreatesInventoryFixtures;
    use RefreshDatabase;

    public function test_staff_can_ingest_temperature_log(): void
    {
        ['fridge' => $fridge, 'staff' => $staff] = $this->seedBankContext();

        $this->actingAsApi($staff)
            ->postJson("/api/refrigerators/{$fridge->id}/temperature-logs", [
                'temperature' => 4.2,
                'recorded_at' => now()->toIso8601String(),
            ])
            ->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.temperature', 4.2);

        $this->assertDatabaseHas('temperature_logs', [
            'refrigerator_id' => $fridge->id,
            'temperature' => 4.2,
        ]);
    }

    public function test_critical_streak_creates_alert_via_ingest_pipeline(): void
    {
        ['fridge' => $fridge, 'staff' => $staff] = $this->seedBankContext();

        $base = now()->startOfMinute()->subMinutes(11);
        for ($i = 0; $i < 11; $i++) {
            TemperatureLog::factory()->critical()->create([
                'refrigerator_id' => $fridge->id,
                'recorded_at' => $base->copy()->addMinutes($i),
            ]);
        }

        $this->actingAsApi($staff)
            ->postJson("/api/refrigerators/{$fridge->id}/temperature-logs", [
                'temperature' => 9.5,
                'recorded_at' => $base->copy()->addMinutes(11)->toIso8601String(),
            ])
            ->assertCreated();

        $this->assertTrue(
            Alert::query()
                ->where('refrigerator_id', $fridge->id)
                ->where('severity', AlertSeverity::Critical)
                ->unresolved()
                ->exists()
        );
    }

    public function test_risk_analysis_endpoint(): void
    {
        ['fridge' => $fridge, 'admin' => $admin] = $this->seedBankContext();

        TemperatureLog::factory()->count(5)->safe()->create([
            'refrigerator_id' => $fridge->id,
            'recorded_at' => now()->subMinutes(5),
        ]);

        $this->actingAsApi($admin)
            ->getJson("/api/refrigerators/{$fridge->id}/risk-analysis")
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonStructure(['data' => ['analysis' => ['total_minutes', 'risk_percentage', 'health_score']]]);
    }
}
