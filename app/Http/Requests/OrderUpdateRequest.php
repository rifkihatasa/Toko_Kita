<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OrderUpdateRequest extends FormRequest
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
            'buyer_id' => 'required|integer|exists:users,id',
            'completed_at' => 'nullable|date',
            'courier' => 'nullable|string|max:255',
            'discount_amount' => 'sometimes|numeric',
            'grand_total' => 'sometimes|numeric',
            'invoice_number' => 'required|string|max:255|unique:orders,invoice_number,' . ($this->route('order') ? (is_object($this->route('order')) ? $this->route('order')->id : $this->route('order')) : ''),
            'notes' => 'nullable|string',
            'payment_proof' => 'nullable|string|max:255',
            'payment_status' => 'sometimes|string|max:255',
            'shipping_address' => 'required|string',
            'shipping_cost' => 'sometimes|numeric',
            'shipping_courier' => 'required|string|max:255',
            'shipping_receipt_number' => 'nullable|string|max:255',
            'snap_token' => 'nullable|string|max:255',
            'status' => 'sometimes|string|max:255',
            'store_id' => 'required|integer|exists:stores,id',
            'total_amount' => 'required|numeric',
            'waybill' => 'nullable|string|max:255',
        ];
    }
}
