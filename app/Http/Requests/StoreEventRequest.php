<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'        => ['required', 'string', 'max:255'],
            'date'        => ['required', 'date', 'after_or_equal:today'],
            'location'    => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'O nome do evento é obrigatório.',
            'date.required'        => 'A data do evento é obrigatória.',
            'date.date'            => 'A data informada não é válida.',
            'date.after_or_equal'  => 'A data do evento não pode ser no passado.',
        ];
    }
}
