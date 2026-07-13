<?php

namespace App\Http\Requests\Refrigerator;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRefrigeratorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->canManageInventory() ?? false;
    }

    public function rules(): array
    {
        return [
            'blood_bank_id' => ['required', 'exists:blood_banks,id'],
            'name' => ['required', 'string', 'max:255'],
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('refrigerators', 'code')->where(fn ($q) => $q->where('blood_bank_id', $this->input('blood_bank_id'))),
            ],
            'location' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'min_safe_temp' => ['nullable', 'numeric'],
            'max_safe_temp' => ['nullable', 'numeric', 'gte:min_safe_temp'],
        ];
    }
}
