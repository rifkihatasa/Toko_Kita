<?php

namespace App\Policies;

use App\Models\User;
use App\Models\StoreCategory;
use Illuminate\Auth\Access\HandlesAuthorization;

class StoreCategoryPolicy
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

    public function view(User $user, StoreCategory $storeCategory): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->role === 'penjual' && $user->store()->exists();
    }

    public function update(User $user, StoreCategory $storeCategory): bool
    {
        return $user->role === 'penjual' && $user->store && $user->store->id === $storeCategory->store_id;
    }

    public function delete(User $user, StoreCategory $storeCategory): bool
    {
        return $user->role === 'penjual' && $user->store && $user->store->id === $storeCategory->store_id;
    }
}
