<?php

namespace App\Http\Requests\BloodBag;

use App\Enums\BloodBagStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBloodBagRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', \App\Models\BloodBag::class) ?? false;
    }

    public function rules(): array
    {
        return [
            'refrigerator_id' => ['required', 'exists:refrigerators,id'],
            'bag_number' => ['required', 'string', 'max:100', 'unique:blood_bags,bag_number'],
            'blood_group' => ['required', 'string', 'max:5', Rule::in(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'])],
            'donor_name' => ['required', 'string', 'max:255'],
            'collection_date' => ['required', 'date', 'before_or_equal:today'],
            'expiry_date' => ['required', 'date', 'after_or_equal:collection_date'],
            'quantity_ml' => ['required', 'integer', 'min:1', 'max:1000'],
            'status' => ['nullable', Rule::enum(BloodBagStatus::class)],
        ];
    }
}
