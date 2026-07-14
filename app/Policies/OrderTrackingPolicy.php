<?php

namespace App\Policies;

use App\Models\User;
use App\Models\OrderTracking;
use Illuminate\Auth\Access\HandlesAuthorization;

class OrderTrackingPolicy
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

    public function view(User $user, OrderTracking $orderTracking): bool
    {
        return $user->id === $orderTracking->order->buyer_id || ($user->role === 'penjual' && $user->store && $user->store->id === $orderTracking->order->store_id);
    }

    public function create(User $user): bool
    {
        return $user->role === 'penjual' && $user->store()->exists();
    }

    public function update(User $user, OrderTracking $orderTracking): bool
    {
        return false;
    }

    public function delete(User $user, OrderTracking $orderTracking): bool
    {
        return false;
    }
}
