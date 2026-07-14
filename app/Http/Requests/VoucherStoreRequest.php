<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VoucherStoreRequest extends FormRequest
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
            'code' => 'required|string|max:255|unique:vouchers,code',
            'discount_type' => 'required|string|max:255',
            'discount_value' => 'required|numeric',
            'end_date' => 'required|date',
            'max_discount' => 'nullable|numeric',
            'min_spend' => 'sometimes|numeric',
            'quota' => 'sometimes|integer',
            'start_date' => 'required|date',
            'store_id' => 'nullable|integer|exists:stores,id',
        ];
    }
}
