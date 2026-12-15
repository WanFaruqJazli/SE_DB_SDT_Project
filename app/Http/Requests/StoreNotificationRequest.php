<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreNotificationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->is_admin;
    }
    public function rules(): array
    {
        return [
            'user_id' => ['required', Rule::exists('users', 'id')->where('is_admin', false)],
            'title' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:3000'],
            'assessment_id' => ['nullable', 'integer', 'exists:screening_assessments,id'],
        ];
    }
}

