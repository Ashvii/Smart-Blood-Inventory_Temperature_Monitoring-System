<?php

namespace App\Console\Commands;

use App\Enums\BloodBagStatus;
use App\Models\BloodBag;
use Illuminate\Console\Command;

class MarkExpiredBloodBags extends Command
{
    protected $signature = 'blood-bags:mark-expired';

    protected $description = 'Mark blood bags past expiry date as expired';

    public function handle(): int
    {
        $count = BloodBag::query()
            ->where('status', '!=', BloodBagStatus::Expired)
            ->where('status', '!=', BloodBagStatus::Dispatched)
            ->whereDate('expiry_date', '<', now()->toDateString())
            ->update(['status' => BloodBagStatus::Expired]);

        $this->info("Marked {$count} blood bag(s) as expired.");

        return self::SUCCESS;
    }
}
