<?php

namespace App\Models;

use App\Enums\TemperatureStatus;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TemperatureLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'refrigerator_id',
        'temperature',
        'recorded_at',
    ];

    protected $appends = [
        'status',
        'is_unsafe',
    ];

    protected function casts(): array
    {
        return [
            'temperature' => 'float',
            'recorded_at' => 'datetime',
        ];
    }

    public function refrigerator(): BelongsTo
    {
        return $this->belongsTo(Refrigerator::class);
    }

    protected function status(): Attribute
    {
        return Attribute::get(
            fn (): string => TemperatureStatus::fromTemperature((float) $this->temperature)->value
        );
    }

    protected function isUnsafe(): Attribute
    {
        return Attribute::get(
            fn (): bool => TemperatureStatus::fromTemperature((float) $this->temperature)->isUnsafe()
        );
    }
}
