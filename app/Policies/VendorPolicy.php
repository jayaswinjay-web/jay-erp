<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Vendor;

class VendorPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('view vendors');
    }

    public function view(User $user, Vendor $vendor): bool
    {
        return $user->can('view vendors');
    }

    public function create(User $user): bool
    {
        return $user->can('create vendors');
    }

    public function update(User $user, Vendor $vendor): bool
    {
        return $user->can('edit vendors');
    }

    public function delete(User $user, Vendor $vendor): bool
    {
        return $user->can('delete vendors');
    }
}
