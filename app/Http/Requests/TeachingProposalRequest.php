<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TeachingProposalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth('user')->check()
            && auth('user')->user()->roles()->whereIn('name', ['docente', 'tecnico', 'servidor'])->exists();
    }

    public function rules(): array
    {
        return [
            'type' => ['required', Rule::in(['minicurso', 'palestra', 'monitoria', 'oficina'])],
            'workload_hours' => ['required', 'integer', 'between:1,1000'],
            'weekdays' => ['required', 'array', 'min:1', 'max:7'],
            'weekdays.*' => ['required', 'integer', 'distinct', 'between:0,6'],
            'hours_per_day' => ['required', 'numeric', 'between:0.5,24'],
            'resources' => ['required', 'string', 'max:5000'],
            'modality' => ['required', Rule::in(['ead', 'presencial', 'hibrido'])],
        ];
    }
}
