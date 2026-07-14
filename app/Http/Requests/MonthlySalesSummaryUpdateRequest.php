<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MonthlySalesSummaryUpdateRequest extends FormRequest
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
            'gross_profit' => 'sometimes|numeric',
            'month' => 'required|integer|unique:monthly_sales_summaries,month,' . ($this->route('monthly_sales_summary') ? (is_object($this->route('monthly_sales_summary')) ? $this->route('monthly_sales_summary')->id : $this->route('monthly_sales_summary')) : ''),
            'store_id' => 'required|integer|exists:stores,id|unique:monthly_sales_summaries,store_id,' . ($this->route('monthly_sales_summary') ? (is_object($this->route('monthly_sales_summary')) ? $this->route('monthly_sales_summary')->id : $this->route('monthly_sales_summary')) : ''),
            'total_cogs' => 'sometimes|numeric',
            'total_orders' => 'sometimes|integer',
            'total_sales' => 'sometimes|numeric',
            'year' => 'required|integer|unique:monthly_sales_summaries,year,' . ($this->route('monthly_sales_summary') ? (is_object($this->route('monthly_sales_summary')) ? $this->route('monthly_sales_summary')->id : $this->route('monthly_sales_summary')) : ''),
        ];
    }
}
