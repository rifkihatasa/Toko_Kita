<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductSalesStatUpdateRequest extends FormRequest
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
            'product_id' => 'required|integer|exists:products,id|unique:product_sales_stats,product_id,' . ($this->route('product_sales_stat') ? (is_object($this->route('product_sales_stat')) ? $this->route('product_sales_stat')->id : $this->route('product_sales_stat')) : ''),
            'total_qty_sold' => 'sometimes|integer',
            'total_revenue' => 'sometimes|numeric',
        ];
    }
}
