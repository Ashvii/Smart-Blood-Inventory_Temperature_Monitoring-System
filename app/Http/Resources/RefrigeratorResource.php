<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RefrigeratorResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'blood_bank_id' => $this->blood_bank_id,
            'name' => $this->name,
            'code' => $this->code,
            'location' => $this->location,
            'is_active' => $this->is_active,
            'min_safe_temp' => $this->min_safe_temp,
            'max_safe_temp' => $this->max_safe_temp,
            'current_status' => $this->current_status,
            'blood_bank' => new BloodBankResource($this->whenLoaded('bloodBank')),
            'blood_bags_count' => $this->whenCounted('bloodBags'),
            'temperature_logs_count' => $this->whenCounted('temperatureLogs'),
            'alerts_count' => $this->whenCounted('alerts'),
            'latest_temperature' => new TemperatureLogResource($this->whenLoaded('latestTemperatureLog')),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
