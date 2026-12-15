<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SubmitAssessmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && $this->user()->u_role === 'parent';
    }

    public function rules(): array
    {
        return [
            'answers'   => ['nullable', 'array'],
            'answers.*' => ['nullable', 'in:yes,no'],
        ];
    }
}