<?php

namespace App\Observers;

use App\Enums\BloodBagStatus;
use App\Models\BloodBag;

class BloodBagObserver
{
    public function creating(BloodBag $bloodBag): void
    {
        if ($bloodBag->expiry_date && $bloodBag->expiry_date->isPast()) {
            $bloodBag->status = BloodBagStatus::Expired;
        }
    }

    public function updating(BloodBag $bloodBag): void
    {
        if (
            $bloodBag->isDirty('expiry_date')
            && $bloodBag->expiry_date
            && $bloodBag->expiry_date->isPast()
            && $bloodBag->status !== BloodBagStatus::Dispatched
        ) {
            $bloodBag->status = BloodBagStatus::Expired;
        }
    }

    public function saving(BloodBag $bloodBag): void
    {
        if (
            $bloodBag->expiry_date
            && $bloodBag->expiry_date->isPast()
            && $bloodBag->status !== BloodBagStatus::Dispatched
            && $bloodBag->status !== BloodBagStatus::Expired
        ) {
            $bloodBag->status = BloodBagStatus::Expired;
        }
    }
}
