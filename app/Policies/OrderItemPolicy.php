<?php

namespace App\Policies;

use App\Models\User;
use App\Models\OrderItem;
use Illuminate\Auth\Access\HandlesAuthorization;

class OrderItemPolicy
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

    public function view(User $user, OrderItem $orderItem): bool
    {
        return $user->id === $orderItem->order->buyer_id || ($user->role === 'penjual' && $user->store && $user->store->id === $orderItem->order->store_id);
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, OrderItem $orderItem): bool
    {
        return false;
    }

    public function delete(User $user, OrderItem $orderItem): bool
    {
        return false;
    }
}
