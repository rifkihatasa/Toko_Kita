<?php

namespace App\Policies;

use App\Models\User;
use App\Models\OrderReturn;
use Illuminate\Auth\Access\HandlesAuthorization;

class OrderReturnPolicy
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

    public function view(User $user, OrderReturn $orderReturn): bool
    {
        return $user->id === $orderReturn->order->buyer_id || ($user->role === 'penjual' && $user->store && $user->store->id === $orderReturn->order->store_id);
    }

    public function create(User $user): bool
    {
        return $user->role === 'pembeli';
    }

    public function update(User $user, OrderReturn $orderReturn): bool
    {
        return $user->role === 'penjual' && $user->store && $user->store->id === $orderReturn->order->store_id;
    }

    public function delete(User $user, OrderReturn $orderReturn): bool
    {
        return false;
    }
}
