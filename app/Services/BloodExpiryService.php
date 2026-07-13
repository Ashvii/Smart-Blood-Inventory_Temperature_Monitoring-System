<?php

namespace App\Services;

use App\Enums\BloodBagStatus;
use App\Models\BloodBag;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

class BloodExpiryService
{
    public function expiringWithinHours(User $user, int $hours = 24)
    {
        return $this->scopedQuery($user)
            ->with(['refrigerator.bloodBank'])
            ->expiringWithinHours($hours)
            ->orderBy('expiry_date')
            ->get();
    }

    public function alreadyExpired(User $user)
    {
        return $this->scopedQuery($user)
            ->with(['refrigerator.bloodBank'])
            ->alreadyExpired()
            ->orderBy('expiry_date')
            ->get();
    }

    public function nearRiskPercentage(User $user, int $hours = 24): array
    {
        $base = $this->scopedQuery($user)
            ->whereNotIn('status', [BloodBagStatus::Dispatched->value]);

        $total = (clone $base)->count();
        $nearRisk = (clone $base)->expiringWithinHours($hours)->count();
        $expired = (clone $base)->alreadyExpired()->count();

        return [
            'total_inventory' => $total,
            'expiring_within_hours' => $hours,
            'near_risk_count' => $nearRisk,
            'expired_count' => $expired,
            'near_risk_percentage' => $total > 0 ? round(($nearRisk / $total) * 100, 2) : 0.0,
            'expired_percentage' => $total > 0 ? round(($expired / $total) * 100, 2) : 0.0,
        ];
    }

    protected function scopedQuery(User $user): Builder
    {
        $query = BloodBag::query();

        if (! $user->isAdmin()) {
            $bankIds = $user->accessibleBloodBankIds();
            $query->whereHas('refrigerator', fn (Builder $q) => $q->whereIn('blood_bank_id', $bankIds));
        }

        return $query;
    }
}
