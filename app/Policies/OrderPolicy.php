<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Order;
use Illuminate\Auth\Access\HandlesAuthorization;

class OrderPolicy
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

    public function view(User $user, Order $order): bool
    {
        return $user->id === $order->buyer_id || ($user->role === 'penjual' && $user->store && $user->store->id === $order->store_id);
    }

    public function create(User $user): bool
    {
        return $user->role === 'pembeli';
    }

    public function update(User $user, Order $order): bool
    {
        return $user->id === $order->buyer_id || ($user->role === 'penjual' && $user->store && $user->store->id === $order->store_id);
    }

    public function delete(User $user, Order $order): bool
    {
        return false;
    }
}
