<?php

namespace App\Policies;

use App\Models\User;
use App\Models\VoucherUsageStat;
use Illuminate\Auth\Access\HandlesAuthorization;

class VoucherUsageStatPolicy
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

    public function view(User $user, VoucherUsageStat $voucherUsageStat): bool
    {
        if ($user->role === 'penjual' && $user->store) {
            return $voucherUsageStat->voucher && $voucherUsageStat->voucher->store_id === $user->store->id;
        }
        return false;
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, VoucherUsageStat $voucherUsageStat): bool
    {
        return false;
    }

    public function delete(User $user, VoucherUsageStat $voucherUsageStat): bool
    {
        return false;
    }
}
