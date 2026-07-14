<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SellerPerformanceStatUpdateRequest extends FormRequest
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
            'store_id' => 'required|integer|exists:stores,id|unique:seller_performance_stats,store_id,' . ($this->route('seller_performance_stat') ? (is_object($this->route('seller_performance_stat')) ? $this->route('seller_performance_stat')->id : $this->route('seller_performance_stat')) : ''),
            'total_revenue' => 'sometimes|numeric',
        ];
    }
}
