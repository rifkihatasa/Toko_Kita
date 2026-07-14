<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VoucherUpdateRequest extends FormRequest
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
            'code' => 'required|string|max:255|unique:vouchers,code,' . ($this->route('voucher') ? (is_object($this->route('voucher')) ? $this->route('voucher')->id : $this->route('voucher')) : ''),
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
