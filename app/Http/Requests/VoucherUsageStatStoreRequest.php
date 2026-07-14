<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VoucherUsageStatStoreRequest extends FormRequest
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
            'times_used' => 'sometimes|integer',
            'total_discount_given' => 'sometimes|numeric',
            'voucher_id' => 'required|integer|exists:vouchers,id|unique:voucher_usage_stats,voucher_id',
        ];
    }
}
