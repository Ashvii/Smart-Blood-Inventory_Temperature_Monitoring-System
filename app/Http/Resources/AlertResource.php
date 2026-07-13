<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AlertResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'refrigerator_id' => $this->refrigerator_id,
            'type' => $this->type?->value,
            'severity' => $this->severity?->value,
            'message' => $this->message,
            'trigger_temperature' => $this->trigger_temperature,
            'duration_minutes' => $this->duration_minutes,
            'started_at' => $this->started_at?->toIso8601String(),
            'ended_at' => $this->ended_at?->toIso8601String(),
            'resolved_at' => $this->resolved_at?->toIso8601String(),
            'refrigerator' => new RefrigeratorResource($this->whenLoaded('refrigerator')),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
