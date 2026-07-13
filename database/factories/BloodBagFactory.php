<?php

namespace Database\Factories;

use App\Enums\BloodBagStatus;
use App\Models\BloodBag;
use App\Models\Refrigerator;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BloodBag>
 */
class BloodBagFactory extends Factory
{
    public function definition(): array
    {
        $collected = now()->subDays(fake()->numberBetween(1, 20));

        return [
            'refrigerator_id' => Refrigerator::factory(),
            'bag_number' => 'BAG-'.fake()->unique()->numerify('######'),
            'blood_group' => fake()->randomElement(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-']),
            'donor_name' => fake()->name(),
            'collection_date' => $collected->toDateString(),
            'expiry_date' => $collected->copy()->addDays(35)->toDateString(),
            'quantity_ml' => 450,
            'status' => BloodBagStatus::Available,
        ];
    }

    public function available(): static
    {
        return $this->state(fn () => ['status' => BloodBagStatus::Available]);
    }

    public function expired(): static
    {
        return $this->state(fn () => [
            'status' => BloodBagStatus::Expired,
            'expiry_date' => now()->subDays(2)->toDateString(),
        ]);
    }

    public function expiringSoon(int $hours = 12): static
    {
        return $this->state(fn () => [
            'status' => BloodBagStatus::Available,
            'expiry_date' => now()->addHours($hours)->toDateString(),
        ]);
    }

    public function dispatched(): static
    {
        return $this->state(fn () => ['status' => BloodBagStatus::Dispatched]);
    }
}
