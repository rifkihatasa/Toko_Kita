<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Courier;
use Illuminate\Auth\Access\HandlesAuthorization;

class CourierPolicy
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

    public function view(User $user, Courier $courier): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, Courier $courier): bool
    {
        return false;
    }

    public function delete(User $user, Courier $courier): bool
    {
        return false;
    }
}
