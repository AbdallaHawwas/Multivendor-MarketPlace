<?php

namespace App\Http\Requests\Users;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'string', 'max:255'],
            'email' => ['sometimes', 'email', Rule::unique('users')->ignore($this->user()->id)],
            'avatar' => ['nullable', 'string', 'max:500'],
            'city_id' => ['nullable', 'exists:cities,id'],
            'type' => ['sometimes', Rule::in(['individual', 'business'])],
        ];
    }
}
