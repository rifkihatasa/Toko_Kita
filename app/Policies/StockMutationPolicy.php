<?php

namespace App\Policies;

use App\Models\User;
use App\Models\StockMutation;
use Illuminate\Auth\Access\HandlesAuthorization;

class StockMutationPolicy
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
        return $user->role === 'penjual' && $user->store()->exists();
    }

    public function view(User $user, StockMutation $stockMutation): bool
    {
        return $user->role === 'penjual' && $user->store && $user->store->id === $stockMutation->product->store_id;
    }

    public function create(User $user): bool
    {
        return $user->role === 'penjual' && $user->store()->exists();
    }

    public function update(User $user, StockMutation $stockMutation): bool
    {
        return false;
    }

    public function delete(User $user, StockMutation $stockMutation): bool
    {
        return false;
    }
}
