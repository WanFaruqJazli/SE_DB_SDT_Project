<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateChildProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && $this->user()->u_role === 'parent';
    }

    public function rules(): array
    {
        $childId = $this->route('id');

        return [
            'c_name'          => ['required', 'string', 'max:100'],
            'date_of_birth'   => ['required', 'date', 'before_or_equal:today'],
            'ic_num'          => ['required', 'string', 'max:20', Rule::unique('child_profiles', 'ic_num')->ignore($childId, 'child_id')],
            'gender'          => ['required', 'in:Male,Female'],
            'medical_history' => ['nullable', 'string'],
        ];
    }
}