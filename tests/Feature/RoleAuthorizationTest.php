<?php

namespace Tests\Feature;

use App\Models\BloodBag;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesInventoryFixtures;
use Tests\TestCase;

class RoleAuthorizationTest extends TestCase
{
    use CreatesInventoryFixtures;
    use RefreshDatabase;

    public function test_monitoring_cannot_create_blood_bags(): void
    {
        ['fridge' => $fridge, 'monitoring' => $monitoring] = $this->seedBankContext();

        $this->actingAsApi($monitoring)
            ->postJson('/api/blood-bags', [
                'refrigerator_id' => $fridge->id,
                'bag_number' => 'BAG-ROLE-1',
                'blood_group' => 'O+',
                'donor_name' => 'Donor',
                'collection_date' => now()->subDay()->toDateString(),
                'expiry_date' => now()->addDays(20)->toDateString(),
                'quantity_ml' => 450,
            ])
            ->assertForbidden();
    }

    public function test_staff_can_create_blood_bags_in_assigned_bank(): void
    {
        ['fridge' => $fridge, 'staff' => $staff] = $this->seedBankContext();

        $this->actingAsApi($staff)
            ->postJson('/api/blood-bags', [
                'refrigerator_id' => $fridge->id,
                'bag_number' => 'BAG-ROLE-2',
                'blood_group' => 'A+',
                'donor_name' => 'Donor',
                'collection_date' => now()->subDay()->toDateString(),
                'expiry_date' => now()->addDays(20)->toDateString(),
                'quantity_ml' => 450,
            ])
            ->assertCreated()
            ->assertJsonPath('success', true);

        $this->assertDatabaseHas('blood_bags', ['bag_number' => 'BAG-ROLE-2']);
    }

    public function test_monitoring_cannot_ingest_temperature(): void
    {
        ['fridge' => $fridge, 'monitoring' => $monitoring] = $this->seedBankContext();

        $this->actingAsApi($monitoring)
            ->postJson("/api/refrigerators/{$fridge->id}/temperature-logs", [
                'temperature' => 4.5,
            ])
            ->assertForbidden();
    }

    public function test_staff_outside_bank_cannot_create_bag(): void
    {
        ['fridge' => $fridge] = $this->seedBankContext();
        $outsider = $this->makeStaff(); // no bank assignment

        $this->actingAsApi($outsider)
            ->postJson('/api/blood-bags', [
                'refrigerator_id' => $fridge->id,
                'bag_number' => 'BAG-OUT-1',
                'blood_group' => 'B+',
                'donor_name' => 'Donor',
                'collection_date' => now()->subDay()->toDateString(),
                'expiry_date' => now()->addDays(20)->toDateString(),
                'quantity_ml' => 450,
            ])
            ->assertForbidden();

        $this->assertDatabaseMissing('blood_bags', ['bag_number' => 'BAG-OUT-1']);
    }

    public function test_unauthenticated_requests_are_rejected(): void
    {
        $this->getJson('/api/dashboard')->assertUnauthorized();
        $this->getJson('/api/blood-bags')->assertUnauthorized();
    }
}
