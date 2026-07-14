<?php

namespace App\Policies;

use App\Models\User;
use App\Models\ProductVariant;
use Illuminate\Auth\Access\HandlesAuthorization;

class ProductVariantPolicy
{
    use HandlesAuthorization;

    /**
     * Perform pre-authorization checks.
     */
    public function before(User $user, string $ability)
    {
        if ($user->role === 'admin') {
            return true;
        }
    }

    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, ProductVariant $productVariant): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->role === 'penjual' && $user->store()->exists();
    }

    public function update(User $user, ProductVariant $productVariant): bool
    {
        return $user->role === 'penjual' && $user->store && $user->store->id === $productVariant->product->store_id;
    }

    public function delete(User $user, ProductVariant $productVariant): bool
    {
        return $user->role === 'penjual' && $user->store && $user->store->id === $productVariant->product->store_id;
    }
}
