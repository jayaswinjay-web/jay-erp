<?php

namespace App\Services;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionService
{
    public function list(array $f = []): LengthAwarePaginator { return new LengthAwarePaginator(new Collection(), 0, 20); }
    public function find(string $id) { return null; }
    public function create(array $d) { return new \stdClass(); }
    public function update(string $id, array $d) { return new \stdClass(); }
    public function delete(string $id) { return true; }
    public function getStats(): array {
        return [
            'total_roles' => \Spatie\Permission\Models\Role::count(),
            'total_permissions' => \Spatie\Permission\Models\Permission::count(),
        ];
    }

    public function getPermissionMatrix(): array
    {
        $roles = Role::all();
        $permissions = Permission::all()->groupBy(function ($p) {
            return explode(' ', $p->name)[0];
        });
        
        $matrix = [];
        foreach ($roles as $role) {
            $rolePermissions = $role->permissions->pluck('name')->toArray();
            $matrix[$role->name] = $rolePermissions;
        }
        
        return $matrix;
    }

    public function assignPermissionToRole(string $roleName, string $permissionName): void
    {
        $role = Role::where('name', $roleName)->first();
        $permission = Permission::where('name', $permissionName)->first();
        
        if ($role && $permission) {
            $role->givePermissionTo($permission);
        }
    }

    public function syncRolePermissions(string $roleName, array $permissionNames): void
    {
        $role = Role::where('name', $roleName)->first();
        
        if ($role) {
            $permissions = Permission::whereIn('name', $permissionNames)->get();
            $role->syncPermissions($permissions);
        }
    }
}
