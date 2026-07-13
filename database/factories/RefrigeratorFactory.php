<?php

namespace Database\Factories;

use App\Models\BloodBank;
use App\Models\Refrigerator;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Refrigerator>
 */
class RefrigeratorFactory extends Factory
{
    public function definition(): array
    {
        return [
            'blood_bank_id' => BloodBank::factory(),
            'name' => 'Fridge '.fake()->unique()->bothify('?#'),
            'code' => strtoupper(fake()->unique()->bothify('FR-##??')),
            'location' => fake()->secondaryAddress(),
            'is_active' => true,
            'min_safe_temp' => 2.0,
            'max_safe_temp' => 6.0,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn () => ['is_active' => false]);
    }
}
