<?php

namespace App\Models;

use App\Enums\BloodBagStatus;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;
use Illuminate\Support\Carbon;

class BloodBag extends Model
{
    use HasFactory;

    protected $fillable = [
        'refrigerator_id',
        'bag_number',
        'blood_group',
        'donor_name',
        'collection_date',
        'expiry_date',
        'quantity_ml',
        'status',
    ];

    protected $appends = [
        'is_expired',
        'days_until_expiry',
    ];

    protected function casts(): array
    {
        return [
            'collection_date' => 'date',
            'expiry_date' => 'date',
            'quantity_ml' => 'integer',
            'status' => BloodBagStatus::class,
        ];
    }

    public function refrigerator(): BelongsTo
    {
        return $this->belongsTo(Refrigerator::class);
    }

    public function bloodBank(): HasOneThrough
    {
        return $this->hasOneThrough(
            BloodBank::class,
            Refrigerator::class,
            'id',
            'id',
            'refrigerator_id',
            'blood_bank_id'
        );
    }

    protected function bagNumber(): Attribute
    {
        return Attribute::make(
            set: fn (string $value) => strtoupper(trim($value)),
        );
    }

    protected function bloodGroup(): Attribute
    {
        return Attribute::make(
            set: fn (string $value) => strtoupper(trim($value)),
        );
    }

    protected function isExpired(): Attribute
    {
        return Attribute::get(function (): bool {
            return $this->expiry_date->isPast()
                || $this->status === BloodBagStatus::Expired;
        });
    }

    protected function daysUntilExpiry(): Attribute
    {
        return Attribute::get(function (): int {
            return (int) Carbon::today()->diffInDays($this->expiry_date, false);
        });
    }

    public function scopeAvailable($query)
    {
        return $query->where('status', BloodBagStatus::Available);
    }

    public function scopeExpiringWithinHours($query, int $hours = 24)
    {
        $from = now()->toDateString();
        $to = now()->copy()->addHours($hours)->toDateString();

        return $query
            ->whereNotIn('status', [BloodBagStatus::Expired->value, BloodBagStatus::Dispatched->value])
            ->whereDate('expiry_date', '>=', $from)
            ->whereDate('expiry_date', '<=', $to);
    }

    public function scopeAlreadyExpired($query)
    {
        return $query->where(function ($q) {
            $q->where('status', BloodBagStatus::Expired)
                ->orWhereDate('expiry_date', '<', now()->toDateString());
        });
    }
}
