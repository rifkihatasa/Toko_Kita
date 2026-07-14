<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReviewUpdateRequest extends FormRequest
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
            'comment' => 'nullable|string',
            'is_moderated' => 'sometimes|boolean',
            'moderated_at' => 'nullable|date',
            'moderated_by' => 'nullable|integer|exists:users,id',
            'order_item_id' => 'required|integer|exists:order_items,id',
            'product_id' => 'required|integer|exists:products,id',
            'rating' => 'required|integer',
            'user_id' => 'required|integer|exists:users,id',
        ];
    }
}
