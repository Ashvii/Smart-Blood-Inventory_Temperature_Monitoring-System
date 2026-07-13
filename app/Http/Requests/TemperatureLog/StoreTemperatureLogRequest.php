<?php

namespace App\Http\Requests\TemperatureLog;

use Illuminate\Foundation\Http\FormRequest;

class StoreTemperatureLogRequest extends FormRequest
{
    public function authorize(): bool
    {
        $refrigerator = $this->route('refrigerator');

        return $this->user()?->can('ingestTemperature', $refrigerator) ?? false;
    }

    public function rules(): array
    {
        return [
            'temperature' => ['required', 'numeric', 'between:-50,50'],
            'recorded_at' => ['nullable', 'date'],
        ];
    }
}
