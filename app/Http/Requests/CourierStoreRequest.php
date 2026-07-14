<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CourierStoreRequest extends FormRequest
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
            'base_rate' => 'required|numeric',
            'code' => 'required|string|max:255|unique:couriers,code',
            'estimated_days' => 'required|string|max:255',
            'name' => 'required|string|max:255',
        ];
    }
}
