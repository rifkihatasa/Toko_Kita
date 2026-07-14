<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OrderItemUpdateRequest extends FormRequest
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
            'order_id' => 'required|integer|exists:orders,id',
            'price' => 'required|numeric',
            'product_id' => 'required|integer|exists:products,id',
            'purchase_price' => 'sometimes|numeric',
            'quantity' => 'required|integer',
            'subtotal' => 'sometimes|numeric',
            'variant_id' => 'nullable|integer|exists:variants,id',
        ];
    }
}
