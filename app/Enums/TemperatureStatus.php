<?php

namespace App\Enums;

enum TemperatureStatus: string
{
    case Safe = 'safe';
    case Warning = 'warning';
    case Critical = 'critical';

    public static function fromTemperature(float $temperature): self
    {
        if ($temperature >= 2.0 && $temperature <= 6.0) {
            return self::Safe;
        }

        if ($temperature > 6.0 && $temperature <= 8.0) {
            return self::Warning;
        }

        if ($temperature > 8.0) {
            return self::Critical;
        }

        // Below 2°C is also unsafe (too cold)
        return self::Warning;
    }

    public function isUnsafe(): bool
    {
        return $this !== self::Safe;
    }

    public function isCritical(): bool
    {
        return $this === self::Critical;
    }
}
