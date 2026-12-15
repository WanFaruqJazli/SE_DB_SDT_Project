<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateNotificationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('recipient'));
    }
    public function rules(): array
    {
        return ['action' => ['required', 'in:read,unread,archive,restore']];
    }
}
