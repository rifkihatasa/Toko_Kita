<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OrderReturnUpdateRequest extends FormRequest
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
            'admin_notes' => 'nullable|string',
            'order_id' => 'required|integer|exists:orders,id',
            'photo' => 'nullable|string|max:255',
            'reason' => 'required|string',
            'status' => 'sometimes|string|max:255',
        ];
    }
}
