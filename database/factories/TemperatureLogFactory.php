<?php

namespace Database\Factories;

use App\Models\Refrigerator;
use App\Models\TemperatureLog;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TemperatureLog>
 */
class TemperatureLogFactory extends Factory
{
    public function definition(): array
    {
        return [
            'refrigerator_id' => Refrigerator::factory(),
            'temperature' => fake()->randomFloat(2, 3.0, 5.5),
            'recorded_at' => now(),
        ];
    }

    public function safe(): static
    {
        return $this->state(fn () => ['temperature' => 4.5]);
    }

    public function warning(): static
    {
        return $this->state(fn () => ['temperature' => 7.0]);
    }

    public function critical(): static
    {
        return $this->state(fn () => ['temperature' => 9.0]);
    }
}
