<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreFollowUpNotificationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && $this->user()->is_admin;
    }

    public function rules(): array
    {
        return [
            'assessment_id' => ['required', 'integer', 'exists:screening_assessments,assessment_id'],
            'message'       => ['required', 'string', 'max:2000'],
        ];
    }
}