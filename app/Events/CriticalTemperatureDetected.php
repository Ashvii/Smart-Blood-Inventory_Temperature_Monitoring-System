<?php

namespace App\Events;

use App\Models\Alert;
use App\Models\Refrigerator;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class CriticalTemperatureDetected implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public Refrigerator $refrigerator,
        public Alert $alert,
    ) {}

    public function broadcastOn(): array
    {
        return [
            new Channel('dashboard'),
            new Channel('alerts'),
            new Channel('blood-banks.'.$this->refrigerator->blood_bank_id),
        ];
    }

    public function broadcastAs(): string
    {
        return 'critical.temperature';
    }

    public function broadcastWith(): array
    {
        return [
            'alert_id' => $this->alert->id,
            'refrigerator_id' => $this->refrigerator->id,
            'refrigerator_code' => $this->refrigerator->code,
            'blood_bank_id' => $this->refrigerator->blood_bank_id,
            'severity' => $this->alert->severity?->value,
            'message' => $this->alert->message,
            'trigger_temperature' => $this->alert->trigger_temperature,
            'started_at' => $this->alert->started_at?->toIso8601String(),
        ];
    }
}
