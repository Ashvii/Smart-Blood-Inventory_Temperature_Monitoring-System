<?php

namespace Tests\Unit;

use App\Enums\BloodBagStatus;
use App\Models\BloodBag;
use App\Models\BloodBank;
use App\Models\Refrigerator;
use App\Services\BloodExpiryService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesInventoryFixtures;
use Tests\TestCase;

class BloodExpiryServiceTest extends TestCase
{
    use CreatesInventoryFixtures;
    use RefreshDatabase;

    public function test_near_risk_and_expiry_counts(): void
    {
        $bank = BloodBank::factory()->create();
        $fridge = Refrigerator::factory()->create(['blood_bank_id' => $bank->id]);
        $admin = $this->makeAdmin();

        BloodBag::factory()->create([
            'refrigerator_id' => $fridge->id,
            'status' => BloodBagStatus::Available,
            'expiry_date' => now()->addHours(10)->toDateString(),
        ]);
        BloodBag::factory()->create([
            'refrigerator_id' => $fridge->id,
            'status' => BloodBagStatus::Available,
            'expiry_date' => now()->addDays(20)->toDateString(),
        ]);
        BloodBag::factory()->expired()->create(['refrigerator_id' => $fridge->id]);
        BloodBag::factory()->dispatched()->create(['refrigerator_id' => $fridge->id]);

        $service = app(BloodExpiryService::class);

        $this->assertCount(1, $service->expiringWithinHours($admin, 24));
        $this->assertCount(1, $service->alreadyExpired($admin));

        $stats = $service->nearRiskPercentage($admin, 24);

        // dispatched excluded from inventory base => 3 total, 1 near-risk, 1 expired
        $this->assertSame(3, $stats['total_inventory']);
        $this->assertSame(1, $stats['near_risk_count']);
        $this->assertSame(1, $stats['expired_count']);
        $this->assertSame(33.33, $stats['near_risk_percentage']);
    }

    public function test_staff_is_scoped_to_assigned_blood_banks(): void
    {
        $bankA = BloodBank::factory()->create();
        $bankB = BloodBank::factory()->create();
        $fridgeA = Refrigerator::factory()->create(['blood_bank_id' => $bankA->id]);
        $fridgeB = Refrigerator::factory()->create(['blood_bank_id' => $bankB->id]);
        $staff = $this->makeStaff($bankA);

        BloodBag::factory()->expired()->create(['refrigerator_id' => $fridgeA->id]);
        BloodBag::factory()->expired()->create(['refrigerator_id' => $fridgeB->id]);

        $expired = app(BloodExpiryService::class)->alreadyExpired($staff);

        $this->assertCount(1, $expired);
        $this->assertSame($fridgeA->id, $expired->first()->refrigerator_id);
    }
}
