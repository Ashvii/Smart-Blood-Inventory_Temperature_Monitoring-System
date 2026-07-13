<?php

namespace Tests\Feature;

use App\Enums\AlertSeverity;
use App\Enums\AlertType;
use App\Models\Alert;
use App\Models\BloodBag;
use App\Models\TemperatureLog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesInventoryFixtures;
use Tests\TestCase;

class DashboardApiTest extends TestCase
{
    use CreatesInventoryFixtures;
    use RefreshDatabase;

    public function test_dashboard_overview(): void
    {
        ['fridge' => $fridge, 'admin' => $admin] = $this->seedBankContext();
        BloodBag::factory()->count(3)->create(['refrigerator_id' => $fridge->id]);
        TemperatureLog::factory()->safe()->create([
            'refrigerator_id' => $fridge->id,
            'recorded_at' => now(),
        ]);

        $this->actingAsApi($admin)
            ->getJson('/api/dashboard')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonStructure([
                'data' => [
                    'total_blood_bags',
                    'available_stock_by_blood_group',
                    'refrigerator_health_score',
                    'critical_temperature_alerts',
                    'near_risk_inventory',
                ],
            ]);
    }

    public function test_live_dashboard_snapshot(): void
    {
        ['fridge' => $fridge, 'admin' => $admin] = $this->seedBankContext();
        TemperatureLog::factory()->critical()->create([
            'refrigerator_id' => $fridge->id,
            'recorded_at' => now(),
        ]);
        Alert::factory()->unresolved()->create([
            'refrigerator_id' => $fridge->id,
            'type' => AlertType::Temperature,
            'severity' => AlertSeverity::Critical,
        ]);

        $this->actingAsApi($admin)
            ->getJson('/api/dashboard/live')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonStructure([
                'data' => [
                    'server_time',
                    'revision',
                    'overview',
                    'latest_temperatures',
                    'unresolved_alerts',
                    'unresolved_alert_count',
                ],
            ])
            ->assertJsonPath('data.unresolved_alert_count', 1);
    }

    public function test_expiry_analytics_endpoints(): void
    {
        ['fridge' => $fridge, 'admin' => $admin] = $this->seedBankContext();
        BloodBag::factory()->expiringSoon(8)->create(['refrigerator_id' => $fridge->id]);
        BloodBag::factory()->expired()->create(['refrigerator_id' => $fridge->id]);

        $this->actingAsApi($admin)->getJson('/api/analytics/expiry/within-24h')->assertOk();
        $this->actingAsApi($admin)->getJson('/api/analytics/expiry/expired')->assertOk();
        $this->actingAsApi($admin)->getJson('/api/analytics/expiry/near-risk')
            ->assertOk()
            ->assertJsonStructure(['data' => ['near_risk_percentage', 'expired_percentage']]);
    }

    public function test_resolve_alert_requires_staff_or_admin(): void
    {
        ['fridge' => $fridge, 'staff' => $staff, 'monitoring' => $monitoring] = $this->seedBankContext();
        $alert = Alert::factory()->unresolved()->create(['refrigerator_id' => $fridge->id]);

        $this->actingAsApi($monitoring)
            ->postJson("/api/alerts/{$alert->id}/resolve")
            ->assertForbidden();

        $this->actingAsApi($staff)
            ->postJson("/api/alerts/{$alert->id}/resolve")
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->assertNotNull($alert->fresh()->resolved_at);
    }
}
