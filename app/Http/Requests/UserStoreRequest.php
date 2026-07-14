<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'address' => 'nullable|string',
            'avatar' => 'nullable|string|max:255',
            'email' => 'required|string|max:255|email|unique:users,email',
            'email_verified_at' => 'nullable|date',
            'is_active' => 'sometimes|boolean',
            'name' => 'required|string|max:255',
            'password' => 'required|string|max:255',
            'phone' => 'nullable|string|max:255',
            'remember_token' => 'nullable|string|max:100',
            'role' => 'sometimes',
        ];
    }
}
