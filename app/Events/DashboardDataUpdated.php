<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class DashboardDataUpdated implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public int $revision,
        public ?int $bloodBankId = null,
        public string $reason = 'update',
    ) {}

    public function broadcastOn(): array
    {
        $channels = [new Channel('dashboard')];

        if ($this->bloodBankId) {
            $channels[] = new Channel('blood-banks.'.$this->bloodBankId);
        }

        return $channels;
    }

    public function broadcastAs(): string
    {
        return 'dashboard.updated';
    }

    public function broadcastWith(): array
    {
        return [
            'revision' => $this->revision,
            'blood_bank_id' => $this->bloodBankId,
            'reason' => $this->reason,
            'server_time' => now()->toIso8601String(),
        ];
    }
}
