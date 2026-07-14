<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SalesSummaryStoreRequest extends FormRequest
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
            'date' => 'required|date|unique:sales_summaries,date',
            'gross_profit' => 'sometimes|numeric',
            'store_id' => 'required|integer|exists:stores,id|unique:sales_summaries,store_id',
            'total_cogs' => 'sometimes|numeric',
            'total_orders' => 'sometimes|integer',
            'total_sales' => 'sometimes|numeric',
        ];
    }
}
