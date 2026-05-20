<?php

namespace App\Livewire\Settings;

use Livewire\Component;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\DB;

class RolePermissions extends Component
{
    public $roles = [];
    public $permissions = [];
    public $permissionGroups = [];
    public $matrix = [];
    public $selectedRole = null;
    public $saving = false;
    public $saved = false;

    public function mount()
    {
        if (!auth()->user()->hasRole('Super Admin')) {
            abort(403, 'Access denied');
        }
        $this->loadData();
    }

    public function loadData()
    {
        $this->roles = Role::where('name', '!=', 'Super Admin')->get()->toArray();
        
        $allPermissions = Permission::all();
        
        $grouped = [];
        foreach ($allPermissions as $perm) {
            $parts = explode(' ', $perm->name);
            $group = $parts[0] ?? 'other';
            if (!isset($grouped[$group])) {
                $grouped[$group] = [];
            }
            $grouped[$group][] = $perm;
        }
        
        $this->permissionGroups = $grouped;
        $this->permissions = $allPermissions->pluck('name')->toArray();
        
        $this->loadMatrix();
    }

    public function loadMatrix()
    {
        $this->matrix = [];
        foreach ($this->roles as $role) {
            $roleModel = Role::find($role['id']);
            if ($roleModel) {
                $perms = $roleModel->permissions->pluck('name')->toArray();
                $this->matrix[$role['id']] = $perms;
            }
        }
    }

    public function selectRole($roleId)
    {
        $this->selectedRole = $roleId;
        $this->saved = false;
    }

    public function togglePermission($roleId, $permission)
    {
        $roleId = (int) $roleId;
        
        if (!isset($this->matrix[$roleId])) {
            $this->matrix[$roleId] = [];
        }
        
        $key = array_search($permission, $this->matrix[$roleId]);
        if ($key !== false) {
            unset($this->matrix[$roleId][$key]);
            $this->matrix[$roleId] = array_values($this->matrix[$roleId]);
        } else {
            $this->matrix[$roleId][] = $permission;
        }
        
        $this->matrix[$roleId] = array_values($this->matrix[$roleId]);
    }

    public function save()
    {
        $this->saving = true;
        
        foreach ($this->matrix as $roleId => $permissions) {
            $role = Role::find($roleId);
            if ($role) {
                $role->syncPermissions($permissions);
            }
        }
        
        $this->saving = false;
        $this->saved = true;
        
        $this->dispatch('saved', message: 'Permissions saved successfully!');
        
        $this->loadMatrix();
    }

    public function render()
    {
        return view('livewire.settings.role-permissions');
    }
}