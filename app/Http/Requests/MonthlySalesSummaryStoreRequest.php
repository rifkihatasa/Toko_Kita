<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MonthlySalesSummaryStoreRequest extends FormRequest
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
            'month' => 'required|integer|unique:monthly_sales_summaries,month',
            'store_id' => 'required|integer|exists:stores,id|unique:monthly_sales_summaries,store_id',
            'total_cogs' => 'sometimes|numeric',
            'total_orders' => 'sometimes|integer',
            'total_sales' => 'sometimes|numeric',
            'year' => 'required|integer|unique:monthly_sales_summaries,year',
        ];
    }
}
