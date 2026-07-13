<?php

namespace App\Policies;

use App\Models\BloodBag;
use App\Models\User;

class BloodBagPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, BloodBag $bloodBag): bool
    {
        return $user->belongsToBloodBank($bloodBag->refrigerator->blood_bank_id);
    }

    public function create(User $user): bool
    {
        return $user->canManageInventory();
    }

    public function update(User $user, BloodBag $bloodBag): bool
    {
        return $user->canManageInventory()
            && $user->belongsToBloodBank($bloodBag->refrigerator->blood_bank_id);
    }

    public function delete(User $user, BloodBag $bloodBag): bool
    {
        return $user->isAdmin()
            || ($user->isStaff() && $user->belongsToBloodBank($bloodBag->refrigerator->blood_bank_id));
    }
}
