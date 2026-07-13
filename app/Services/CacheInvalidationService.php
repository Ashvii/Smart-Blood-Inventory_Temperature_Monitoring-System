<?php

namespace App\Services;

use App\Enums\UserRole;
use App\Events\DashboardDataUpdated;
use App\Models\User;
use Illuminate\Support\Facades\Cache;

class CacheInvalidationService
{
    public function dashboardKey(int $userId): string
    {
        return 'dashboard:overview:user:'.$userId;
    }

    public function riskKey(int $refrigeratorId, string $date): string
    {
        return 'risk:fridge:'.$refrigeratorId.':'.$date;
    }

    public function revisionKey(): string
    {
        return 'dashboard:revision';
    }

    public function currentRevision(): int
    {
        return (int) Cache::get($this->revisionKey(), 0);
    }

    public function bumpRevision(?int $bloodBankId = null, string $reason = 'update'): int
    {
        $revision = (int) round(microtime(true) * 1000);
        Cache::forever($this->revisionKey(), $revision);

        event(new DashboardDataUpdated($revision, $bloodBankId, $reason));

        return $revision;
    }

    public function forgetDashboardForUser(int $userId): void
    {
        Cache::forget($this->dashboardKey($userId));
    }

    public function forgetRisk(int $refrigeratorId, ?string $date = null): void
    {
        Cache::forget($this->riskKey($refrigeratorId, $date ?? now()->toDateString()));
    }

    public function forgetDashboardsForBloodBank(int $bloodBankId): void
    {
        $userIds = User::query()
            ->where(function ($q) use ($bloodBankId) {
                $q->where('role', UserRole::Admin)
                    ->orWhereHas('bloodBanks', fn ($banks) => $banks->where('blood_banks.id', $bloodBankId));
            })
            ->pluck('id');

        foreach ($userIds as $userId) {
            $this->forgetDashboardForUser((int) $userId);
        }

        $this->bumpRevision($bloodBankId, 'blood_bank_change');
    }

    public function forgetAllDashboards(): void
    {
        User::query()->pluck('id')->each(
            fn ($userId) => $this->forgetDashboardForUser((int) $userId)
        );

        $this->bumpRevision(null, 'global_change');
    }

    public function forgetAfterBloodBagChange(?int $bloodBankId = null): void
    {
        if ($bloodBankId) {
            $this->forgetDashboardsForBloodBank($bloodBankId);

            return;
        }

        $this->forgetAllDashboards();
    }

    public function forgetAfterTemperatureChange(int $refrigeratorId, int $bloodBankId): void
    {
        $this->forgetRisk($refrigeratorId);

        $userIds = User::query()
            ->where(function ($q) use ($bloodBankId) {
                $q->where('role', UserRole::Admin)
                    ->orWhereHas('bloodBanks', fn ($banks) => $banks->where('blood_banks.id', $bloodBankId));
            })
            ->pluck('id');

        foreach ($userIds as $userId) {
            $this->forgetDashboardForUser((int) $userId);
        }

        $this->bumpRevision($bloodBankId, 'temperature');
    }

    public function forgetAfterAlert(int $refrigeratorId, int $bloodBankId): void
    {
        $this->forgetRisk($refrigeratorId);

        $userIds = User::query()
            ->where(function ($q) use ($bloodBankId) {
                $q->where('role', UserRole::Admin)
                    ->orWhereHas('bloodBanks', fn ($banks) => $banks->where('blood_banks.id', $bloodBankId));
            })
            ->pluck('id');

        foreach ($userIds as $userId) {
            $this->forgetDashboardForUser((int) $userId);
        }

        $this->bumpRevision($bloodBankId, 'alert');
    }
}
