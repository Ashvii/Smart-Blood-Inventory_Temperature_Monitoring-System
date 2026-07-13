<?php

namespace App\Http\Requests\BloodBag;

use App\Enums\BloodBagStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBloodBagRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('blood_bag')) ?? false;
    }

    public function rules(): array
    {
        $bagId = $this->route('blood_bag')?->id;

        return [
            'refrigerator_id' => ['sometimes', 'exists:refrigerators,id'],
            'bag_number' => ['sometimes', 'string', 'max:100', Rule::unique('blood_bags', 'bag_number')->ignore($bagId)],
            'blood_group' => ['sometimes', 'string', 'max:5', Rule::in(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'])],
            'donor_name' => ['sometimes', 'string', 'max:255'],
            'collection_date' => ['sometimes', 'date'],
            'expiry_date' => ['sometimes', 'date', 'after_or_equal:collection_date'],
            'quantity_ml' => ['sometimes', 'integer', 'min:1', 'max:1000'],
            'status' => ['sometimes', Rule::enum(BloodBagStatus::class)],
        ];
    }
}
