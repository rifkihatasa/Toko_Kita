<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductVariantUpdateRequest extends FormRequest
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
            'additional_price' => 'sometimes|numeric',
            'name' => 'required|string|max:255',
            'product_id' => 'required|integer|exists:products,id',
            'stock' => 'sometimes|integer',
        ];
    }
}
