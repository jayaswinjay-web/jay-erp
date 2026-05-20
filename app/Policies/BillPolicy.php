<?php

namespace App\Policies;

use App\Models\Bill;
use App\Models\User;

class BillPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('view bills');
    }

    public function view(User $user, Bill $bill): bool
    {
        return $user->can('view bills');
    }

    public function create(User $user): bool
    {
        return $user->can('create bills');
    }

    public function update(User $user, Bill $bill): bool
    {
        return $user->can('edit bills');
    }

    public function delete(User $user, Bill $bill): bool
    {
        return $user->can('delete bills');
    }

    public function approve(User $user, Bill $bill): bool
    {
        return $user->can('approve bills');
    }
}
