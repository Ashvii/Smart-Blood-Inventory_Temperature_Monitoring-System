<?php

namespace Tests\Unit;

use App\Enums\BloodBagStatus;
use App\Models\BloodBag;
use App\Models\Refrigerator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BloodBagModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_mutators_uppercase_bag_number_and_blood_group(): void
    {
        $fridge = Refrigerator::factory()->create();

        $bag = BloodBag::factory()->create([
            'refrigerator_id' => $fridge->id,
            'bag_number' => ' bag-abc123 ',
            'blood_group' => ' o+ ',
        ]);

        $this->assertSame('BAG-ABC123', $bag->bag_number);
        $this->assertSame('O+', $bag->blood_group);
    }

    public function test_is_expired_accessor(): void
    {
        $fridge = Refrigerator::factory()->create();

        $byDate = BloodBag::factory()->create([
            'refrigerator_id' => $fridge->id,
            'status' => BloodBagStatus::Available,
            'expiry_date' => now()->subDay()->toDateString(),
        ]);

        $byStatus = BloodBag::factory()->create([
            'refrigerator_id' => $fridge->id,
            'status' => BloodBagStatus::Expired,
            'expiry_date' => now()->addDays(10)->toDateString(),
        ]);

        $fresh = BloodBag::factory()->create([
            'refrigerator_id' => $fridge->id,
            'status' => BloodBagStatus::Available,
            'expiry_date' => now()->addDays(20)->toDateString(),
        ]);

        $this->assertTrue($byDate->is_expired);
        $this->assertTrue($byStatus->is_expired);
        $this->assertFalse($fresh->is_expired);
        $this->assertGreaterThan(0, $fresh->days_until_expiry);
    }
}
