<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BloodBagResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'refrigerator_id' => $this->refrigerator_id,
            'bag_number' => $this->bag_number,
            'blood_group' => $this->blood_group,
            'donor_name' => $this->donor_name,
            'collection_date' => $this->collection_date?->toDateString(),
            'expiry_date' => $this->expiry_date?->toDateString(),
            'quantity_ml' => $this->quantity_ml,
            'status' => $this->status?->value,
            'is_expired' => $this->is_expired,
            'days_until_expiry' => $this->days_until_expiry,
            'refrigerator' => new RefrigeratorResource($this->whenLoaded('refrigerator')),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
