<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AttachParticipantRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'participant_id' => ['required', 'exists:participants,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'participant_id.required' => 'Selecione um participante.',
            'participant_id.exists'   => 'Participante não encontrado.',
        ];
    }
}
