<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreReadingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'date' => ['required', 'date', 'before_or_equal:today'],
            'value' => ['required', 'numeric', 'min:0'],
            'photo' => ['nullable', 'image', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return [
            'date.required' => 'Дата показання обов’язкова.',
            'date.before_or_equal' => 'Дата не може бути пізнішою за сьогодні.',
            'value.required' => 'Показання обов’язкове.',
            'value.numeric' => 'Показання повинно бути числом.',
            'photo.image' => 'Фото має бути зображенням.',
            'photo.max' => 'Фото не може бути більшим за 5MB.',
        ];
    }
}
