<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class BloodBank extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'address',
        'phone',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function refrigerators(): HasMany
    {
        return $this->hasMany(Refrigerator::class);
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class)->withTimestamps();
    }

    public function bloodBags(): HasManyThrough
    {
        return $this->hasManyThrough(BloodBag::class, Refrigerator::class);
    }

    public function temperatureLogs(): HasManyThrough
    {
        return $this->hasManyThrough(TemperatureLog::class, Refrigerator::class);
    }
}
