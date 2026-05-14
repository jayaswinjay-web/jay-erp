<?php

namespace App\Policies;

use App\Models\User;

class StockPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('view stock');
    }

    public function view(User $user): bool
    {
        return $user->can('view stock');
    }

    public function receive(User $user): bool
    {
        return $user->can('receive stock');
    }

    public function issue(User $user): bool
    {
        return $user->can('issue stock');
    }

    public function transfer(User $user): bool
    {
        return $user->can('transfer stock');
    }

    public function adjust(User $user): bool
    {
        return $user->can('adjust stock');
    }
}
