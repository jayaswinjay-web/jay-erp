<?php

namespace App\Policies;

use App\Models\SalesOrder;
use App\Models\User;

class SalesOrderPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('view sales orders');
    }

    public function view(User $user, SalesOrder $salesOrder): bool
    {
        return $user->can('view sales orders');
    }

    public function create(User $user): bool
    {
        return $user->can('create sales orders');
    }

    public function update(User $user, SalesOrder $salesOrder): bool
    {
        return $user->can('edit sales orders');
    }

    public function delete(User $user, SalesOrder $salesOrder): bool
    {
        return $user->can('delete sales orders');
    }

    public function convert(User $user, SalesOrder $salesOrder): bool
    {
        return $user->can('convert sales orders');
    }
}
