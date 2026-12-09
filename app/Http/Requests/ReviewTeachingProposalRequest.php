<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReviewTeachingProposalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth('admin')->check() && auth('admin')->user()->can('review_teaching_proposals');
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in(['approved', 'rejected', 'needs_information'])],
            'review_notes' => ['required_if:status,rejected,needs_information', 'nullable', 'string', 'max:5000'],
        ];
    }
}
