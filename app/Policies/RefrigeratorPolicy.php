<?php

namespace App\Policies;

use App\Models\Refrigerator;
use App\Models\User;

class RefrigeratorPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Refrigerator $refrigerator): bool
    {
        return $user->belongsToBloodBank($refrigerator->blood_bank_id);
    }

    public function create(User $user): bool
    {
        return $user->canManageInventory();
    }

    public function update(User $user, Refrigerator $refrigerator): bool
    {
        return $user->canManageInventory()
            && $user->belongsToBloodBank($refrigerator->blood_bank_id);
    }

    public function delete(User $user, Refrigerator $refrigerator): bool
    {
        return $user->isAdmin();
    }

    public function ingestTemperature(User $user, Refrigerator $refrigerator): bool
    {
        return $user->canManageInventory()
            && $user->belongsToBloodBank($refrigerator->blood_bank_id);
    }
}
