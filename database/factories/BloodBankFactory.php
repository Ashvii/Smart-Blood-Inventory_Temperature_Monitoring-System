<?php

namespace Database\Factories;

use App\Models\BloodBank;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BloodBank>
 */
class BloodBankFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->company().' Blood Bank',
            'code' => strtoupper(fake()->unique()->bothify('BB##??')),
            'address' => fake()->streetAddress(),
            'phone' => fake()->numerify('+1-555-####'),
            'is_active' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn () => ['is_active' => false]);
    }
}
