<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class WishlistUpdateRequest extends FormRequest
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
            'product_id' => 'required|integer|exists:products,id|unique:wishlists,product_id,' . ($this->route('wishlist') ? (is_object($this->route('wishlist')) ? $this->route('wishlist')->id : $this->route('wishlist')) : ''),
            'user_id' => 'required|integer|exists:users,id|unique:wishlists,user_id,' . ($this->route('wishlist') ? (is_object($this->route('wishlist')) ? $this->route('wishlist')->id : $this->route('wishlist')) : ''),
        ];
    }
}
