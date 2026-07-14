<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreStoreRequest extends FormRequest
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
            'balance' => 'sometimes|numeric',
            'banner' => 'nullable|string|max:255',
            'city_id' => 'nullable|integer|exists:cities,id',
            'description' => 'nullable|string',
            'logo' => 'nullable|string|max:255',
            'name' => 'required|string|max:255',
            'notes' => 'nullable|string',
            'operational_hours' => 'nullable',
            'shipping_area' => 'nullable|string',
            'slug' => 'required|string|max:255|unique:stores,slug',
            'status' => 'sometimes|string|max:255',
            'user_id' => 'required|integer|exists:users,id|unique:stores,user_id',
        ];
    }
}
