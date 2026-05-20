<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('view users');
    }

    public function viewPermissions(User $user): bool
    {
        return $user->can('view roles');
    }

    public function managePermissions(User $user): bool
    {
        return $user->can('edit roles');
    }

    public function view(User $user, User $model): bool
    {
        return $user->can('view users');
    }

    public function create(User $user): bool
    {
        return $user->can('create users');
    }

    public function update(User $user, User $model): bool
    {
        return $user->can('edit users');
    }

    public function delete(User $user, User $model): bool
    {
        return $user->hasRole('Super Admin') && $user->can('delete users');
    }
}
