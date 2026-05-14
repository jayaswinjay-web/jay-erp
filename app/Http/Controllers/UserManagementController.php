<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopesCompany;
use App\Models\User;
use App\Models\Company;
use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserManagementController extends Controller
{
    use ScopesCompany;

    public function index()
    {
        
        $company = $this->currentCompany();
        $users = User::whereHas('companies', function ($q) use ($company) {
            $q->where('companies.id', $company->id);
        })->paginate(20);
        
        $roles = Role::where('name', '!=', 'Super Admin')->get();
        
        return view('settings.users', compact('users', 'roles'));
    }

    public function store(Request $request)
    {
        
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role_id' => 'required|exists:roles,id',
        ]);
        
        $company = $this->currentCompany();
        
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'status' => $request->status ?? 'active',
        ]);
        
        $user->companies()->attach($company->id, [
            'role' => 'member',
            'status' => $request->status ?? 'active'
        ]);
        
        $role = Role::find($request->role_id);
        if ($role) {
            $user->assignRole($role);
        }
        
        return redirect()->route('users.index')->with('success', 'User created successfully');
    }

    public function update(Request $request, User $user)
    {
        
        
        $request->validate([
            'name' => 'required|string|max:255',
            'role_id' => 'required|exists:roles,id',
        ]);
        
        $company = $this->currentCompany();
        
        $user->update([
            'name' => $request->name,
            'status' => $request->status ?? 'active',
        ]);
        
        if ($request->password) {
            $user->update(['password' => Hash::make($request->password)]);
        }
        
        $role = Role::find($request->role_id);
        if ($role) {
            $user->syncRoles([$role]);
        }
        
        DB::table('company_user')
            ->where('user_id', $user->id)
            ->where('company_id', $company->id)
            ->update(['status' => $request->status ?? 'active']);
        
        return redirect()->route('users.index')->with('success', 'User updated successfully');
    }

    public function destroy(User $user)
    {
        
        $company = $this->currentCompany();
        $user->companies()->detach($company->id);
        $user->delete();
        return redirect()->route('users.index')->with('success', 'User deleted successfully');
    }
}