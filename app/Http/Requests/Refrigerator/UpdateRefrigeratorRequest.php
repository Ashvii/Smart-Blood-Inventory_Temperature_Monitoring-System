<?php

namespace App\Http\Requests\Refrigerator;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRefrigeratorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('refrigerator')) ?? false;
    }

    public function rules(): array
    {
        $fridge = $this->route('refrigerator');
        $bloodBankId = $this->input('blood_bank_id', $fridge?->blood_bank_id);

        return [
            'blood_bank_id' => ['sometimes', 'exists:blood_banks,id'],
            'name' => ['sometimes', 'string', 'max:255'],
            'code' => [
                'sometimes',
                'string',
                'max:50',
                Rule::unique('refrigerators', 'code')
                    ->where(fn ($q) => $q->where('blood_bank_id', $bloodBankId))
                    ->ignore($fridge?->id),
            ],
            'location' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'min_safe_temp' => ['nullable', 'numeric'],
            'max_safe_temp' => ['nullable', 'numeric'],
        ];
    }
}
