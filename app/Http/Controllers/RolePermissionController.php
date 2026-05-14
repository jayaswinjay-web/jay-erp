<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopesCompany;
use App\Services\RolePermissionService;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionController extends Controller
{
    use ScopesCompany;

    protected $rolePermissionService;

    public function __construct(RolePermissionService $rolePermissionService)
    {
        $this->rolePermissionService = $rolePermissionService;
    }

    public function index()
    {
        
        return view('settings.roles');
    }

    public function store(Request $request)
    {
        
        $this->rolePermissionService->assignPermissionToRole($request->role, $request->permission);
        return redirect()->route('roles-permissions.index')->with('success', 'Permission assigned');
    }

    public function update(Request $request)
    {
        
        $this->rolePermissionService->syncRolePermissions($request->role, $request->permissions ?? []);
        return redirect()->route('roles-permissions.index')->with('success', 'Permissions updated');
    }
}