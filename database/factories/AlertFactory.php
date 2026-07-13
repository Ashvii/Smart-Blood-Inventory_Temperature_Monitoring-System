<?php

namespace Database\Factories;

use App\Enums\AlertSeverity;
use App\Enums\AlertType;
use App\Models\Alert;
use App\Models\Refrigerator;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Alert>
 */
class AlertFactory extends Factory
{
    public function definition(): array
    {
        return [
            'refrigerator_id' => Refrigerator::factory(),
            'type' => AlertType::Temperature,
            'severity' => AlertSeverity::Critical,
            'message' => 'Critical temperature detected.',
            'trigger_temperature' => 9.2,
            'duration_minutes' => 12,
            'started_at' => now()->subMinutes(15),
            'ended_at' => now()->subMinutes(3),
            'resolved_at' => null,
        ];
    }

    public function unresolved(): static
    {
        return $this->state(fn () => ['resolved_at' => null]);
    }

    public function resolved(): static
    {
        return $this->state(fn () => [
            'resolved_at' => now(),
            'ended_at' => now()->subMinutes(5),
        ]);
    }

    public function warning(): static
    {
        return $this->state(fn () => [
            'severity' => AlertSeverity::Warning,
            'trigger_temperature' => 7.1,
        ]);
    }
}
