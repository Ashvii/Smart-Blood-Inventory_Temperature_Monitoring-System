<?php

namespace Tests\Feature;

use App\Enums\BloodBagStatus;
use App\Models\BloodBag;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesInventoryFixtures;
use Tests\TestCase;

class BloodBagApiTest extends TestCase
{
    use CreatesInventoryFixtures;
    use RefreshDatabase;

    public function test_index_lists_bags_for_admin(): void
    {
        ['fridge' => $fridge, 'admin' => $admin] = $this->seedBankContext();
        BloodBag::factory()->count(2)->create(['refrigerator_id' => $fridge->id]);

        $this->actingAsApi($admin)
            ->getJson('/api/blood-bags')
            ->assertOk()
            ->assertJsonPath('success', true);
    }

    public function test_crud_lifecycle_for_staff(): void
    {
        ['fridge' => $fridge, 'staff' => $staff] = $this->seedBankContext();

        $create = $this->actingAsApi($staff)->postJson('/api/blood-bags', [
            'refrigerator_id' => $fridge->id,
            'bag_number' => 'BAG-CRUD-1',
            'blood_group' => 'O+',
            'donor_name' => 'Test Donor',
            'collection_date' => now()->subDays(2)->toDateString(),
            'expiry_date' => now()->addDays(30)->toDateString(),
            'quantity_ml' => 450,
            'status' => BloodBagStatus::Available->value,
        ])->assertCreated();

        $id = $create->json('data.id');
        $this->assertSame('BAG-CRUD-1', $create->json('data.bag_number'));
        $this->assertSame('O+', $create->json('data.blood_group'));

        $this->actingAsApi($staff)
            ->getJson("/api/blood-bags/{$id}")
            ->assertOk()
            ->assertJsonPath('data.id', $id);

        $this->actingAsApi($staff)
            ->putJson("/api/blood-bags/{$id}", [
                'status' => BloodBagStatus::Reserved->value,
                'quantity_ml' => 400,
            ])
            ->assertOk()
            ->assertJsonPath('data.status', BloodBagStatus::Reserved->value);

        $this->actingAsApi($staff)
            ->deleteJson("/api/blood-bags/{$id}")
            ->assertOk();

        $this->assertDatabaseMissing('blood_bags', ['id' => $id]);
    }

    public function test_validation_errors_use_api_envelope(): void
    {
        ['fridge' => $fridge, 'staff' => $staff] = $this->seedBankContext();

        $this->actingAsApi($staff)
            ->postJson('/api/blood-bags', [
                'refrigerator_id' => $fridge->id,
            ])
            ->assertStatus(422)
            ->assertJsonPath('success', false)
            ->assertJsonStructure(['errors']);
    }
}
