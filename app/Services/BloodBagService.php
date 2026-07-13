<?php

namespace App\Services;

use App\Models\BloodBag;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class BloodBagService
{
    public function list(User $user, array $filters = []): LengthAwarePaginator
    {
        return $this->scopedQuery($user)
            ->with(['refrigerator.bloodBank'])
            ->when($filters['status'] ?? null, fn (Builder $q, $status) => $q->where('status', $status))
            ->when($filters['blood_group'] ?? null, fn (Builder $q, $group) => $q->where('blood_group', strtoupper($group)))
            ->when($filters['refrigerator_id'] ?? null, fn (Builder $q, $id) => $q->where('refrigerator_id', $id))
            ->when($filters['search'] ?? null, function (Builder $q, $search) {
                $q->where(function (Builder $inner) use ($search) {
                    $inner->where('bag_number', 'like', "%{$search}%")
                        ->orWhere('donor_name', 'like', "%{$search}%");
                });
            })
            ->when(
                isset($filters['available_only']) && filter_var($filters['available_only'], FILTER_VALIDATE_BOOL),
                fn (Builder $q) => $q->available()
            )
            ->latest()
            ->paginate($filters['per_page'] ?? 15);
    }

    public function create(array $data): BloodBag
    {
        return BloodBag::create($data)->load(['refrigerator.bloodBank']);
    }

    public function update(BloodBag $bloodBag, array $data): BloodBag
    {
        $bloodBag->update($data);

        return $bloodBag->fresh()->load(['refrigerator.bloodBank']);
    }

    public function delete(BloodBag $bloodBag): void
    {
        $bloodBag->delete();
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
