<?php

namespace App\Listeners;

use App\Enums\UserRole;
use App\Events\CriticalTemperatureDetected;
use App\Models\User;
use App\Notifications\CriticalTemperatureNotification;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendCriticalTemperatureNotification implements ShouldQueue
{
    public function handle(CriticalTemperatureDetected $event): void
    {
        $bloodBankId = $event->refrigerator->blood_bank_id;

        $recipients = User::query()
            ->where(function ($q) use ($bloodBankId) {
                $q->where('role', UserRole::Admin)
                    ->orWhere(function ($inner) use ($bloodBankId) {
                        $inner->whereIn('role', [UserRole::Staff, UserRole::Monitoring])
                            ->whereHas('bloodBanks', fn ($banks) => $banks->where('blood_banks.id', $bloodBankId));
                    });
            })
            ->get();

        foreach ($recipients as $user) {
            $user->notify(new CriticalTemperatureNotification($event->alert, $event->refrigerator));
        }
    }
}
