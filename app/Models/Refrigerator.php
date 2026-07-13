<?php

namespace App\Models;

use App\Enums\TemperatureStatus;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Refrigerator extends Model
{
    use HasFactory;

    protected $fillable = [
        'blood_bank_id',
        'name',
        'code',
        'location',
        'is_active',
        'min_safe_temp',
        'max_safe_temp',
    ];

    protected $appends = [
        'current_status',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'min_safe_temp' => 'float',
            'max_safe_temp' => 'float',
        ];
    }

    public function bloodBank(): BelongsTo
    {
        return $this->belongsTo(BloodBank::class);
    }

    public function temperatureLogs(): HasMany
    {
        return $this->hasMany(TemperatureLog::class);
    }

    public function bloodBags(): HasMany
    {
        return $this->hasMany(BloodBag::class);
    }

    public function alerts(): HasMany
    {
        return $this->hasMany(Alert::class);
    }

    public function latestTemperatureLog(): HasOne
    {
        return $this->hasOne(TemperatureLog::class)->latestOfMany('recorded_at');
    }

    protected function currentStatus(): Attribute
    {
        return Attribute::get(function (): ?string {
            $latest = $this->relationLoaded('latestTemperatureLog')
                ? $this->latestTemperatureLog
                : $this->latestTemperatureLog()->first();

            if (! $latest) {
                return null;
            }

            return TemperatureStatus::fromTemperature((float) $latest->temperature)->value;
        });
    }
}
