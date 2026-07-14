<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Product;
use Illuminate\Auth\Access\HandlesAuthorization;

class ProductPolicy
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

    public function view(User $user, Product $product): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->role === 'penjual' && $user->store()->exists();
    }

    public function update(User $user, Product $product): bool
    {
        return $user->role === 'penjual' && $user->store && $user->store->id === $product->store_id;
    }

    public function delete(User $user, Product $product): bool
    {
        return $user->role === 'penjual' && $user->store && $user->store->id === $product->store_id;
    }
}
