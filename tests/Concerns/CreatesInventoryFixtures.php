<?php

namespace Tests\Concerns;

use App\Enums\UserRole;
use App\Models\BloodBank;
use App\Models\Refrigerator;
use App\Models\User;

trait CreatesInventoryFixtures
{
    protected function makeAdmin(array $attributes = []): User
    {
        return User::factory()->admin()->create($attributes);
    }

    protected function makeStaff(?BloodBank $bank = null, array $attributes = []): User
    {
        $user = User::factory()->staff()->create($attributes);

        if ($bank) {
            $user->bloodBanks()->attach($bank->id);
        }

        return $user;
    }

    protected function makeMonitoring(?BloodBank $bank = null, array $attributes = []): User
    {
        $user = User::factory()->monitoring()->create($attributes);

        if ($bank) {
            $user->bloodBanks()->attach($bank->id);
        }

        return $user;
    }

    /**
     * @return array{bank: BloodBank, fridge: Refrigerator, admin: User, staff: User, monitoring: User}
     */
    protected function seedBankContext(): array
    {
        $bank = BloodBank::factory()->create();
        $fridge = Refrigerator::factory()->create(['blood_bank_id' => $bank->id]);
        $admin = $this->makeAdmin();
        $staff = $this->makeStaff($bank);
        $monitoring = $this->makeMonitoring($bank);

        return compact('bank', 'fridge', 'admin', 'staff', 'monitoring');
    }

    protected function actingAsApi(User $user): static
    {
        return $this->actingAs($user, 'sanctum');
    }
}
