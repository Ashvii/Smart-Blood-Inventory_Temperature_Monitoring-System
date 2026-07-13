<?php

namespace Tests\Unit;

use App\Enums\TemperatureStatus;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class TemperatureStatusTest extends TestCase
{
    #[DataProvider('temperatureProvider')]
    public function test_classifies_temperature_bands(float $temperature, TemperatureStatus $expected): void
    {
        $status = TemperatureStatus::fromTemperature($temperature);

        $this->assertSame($expected, $status);
        $this->assertSame($expected !== TemperatureStatus::Safe, $status->isUnsafe());
        $this->assertSame($expected === TemperatureStatus::Critical, $status->isCritical());
    }

    public static function temperatureProvider(): array
    {
        return [
            'too cold' => [1.9, TemperatureStatus::Warning],
            'safe lower bound' => [2.0, TemperatureStatus::Safe],
            'safe mid' => [4.5, TemperatureStatus::Safe],
            'safe upper bound' => [6.0, TemperatureStatus::Safe],
            'warning lower' => [6.1, TemperatureStatus::Warning],
            'warning upper' => [8.0, TemperatureStatus::Warning],
            'critical' => [8.1, TemperatureStatus::Critical],
            'very critical' => [12.0, TemperatureStatus::Critical],
        ];
    }
}
