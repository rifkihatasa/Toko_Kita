<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PaymentUpdateRequest extends FormRequest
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
            'amount' => 'required|numeric',
            'order_id' => 'required|integer|exists:orders,id',
            'payment_method' => 'required|string|max:255',
            'payment_proof' => 'nullable|string|max:255',
            'reconciled_at' => 'nullable|date',
            'status' => 'sometimes|string|max:255',
            'verified_by' => 'nullable|integer|exists:users,id',
        ];
    }
}
