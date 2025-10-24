<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMeterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string', 'in:cold_water,hot_water,gas,electricity,heat'],
            'description' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Назва лічильника обов’язкова.',
            'type.required' => 'Тип лічильника обов’язковий.',
            'type.in' => 'Тип повинен бути одним із: cold_water, hot_water, gas, electricity, heat.',
        ];
    }
}
