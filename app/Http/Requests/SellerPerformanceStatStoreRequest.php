<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SellerPerformanceStatStoreRequest extends FormRequest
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
            'cancelled_orders_count' => 'sometimes|integer',
            'completed_orders_count' => 'sometimes|integer',
            'store_id' => 'required|integer|exists:stores,id|unique:seller_performance_stats,store_id',
            'total_revenue' => 'sometimes|numeric',
        ];
    }
}
