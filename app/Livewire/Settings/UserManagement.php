<?php

namespace App\Livewire\Settings;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\User;
use App\Models\Company;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserManagement extends Component
{
    use WithPagination;

    public $search = '';
    public $perPage = 20;
    
    public $showForm = false;
    public $editingId = null;
    
    public $name = '';
    public $email = '';
    public $password = '';
    public $roleId = '';
    public $status = 'active';
    
    public $roles = [];
    public $error = '';

    public function mount()
    {
        $this->loadRoles();
    }

    public function loadRoles()
    {
        $query = Role::where('name', '!=', 'Super Admin');
        if (!auth()->user()->hasRole('Super Admin')) {
            $query->where('name', '!=', 'Enterprise Admin');
        }
        $this->roles = $query->get()->toArray();
    }

    public function render()
    {
        $companyId = session('active_company_id');
        $company = Company::find($companyId);
        
        $query = User::query()
            ->whereHas('companies', function ($q) use ($company) {
                $q->where('companies.id', $company?->id);
            });
        
        if ($this->search) {
            $query->where(function($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('email', 'like', '%' . $this->search . '%');
            });
        }
        
        $users = $query->latest()->paginate($this->perPage);
        
        return view('livewire.settings.user-management', ['users' => $users]);
    }

    public function toggleForm()
    {
        $this->showForm = !$this->showForm;
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->name = '';
        $this->email = '';
        $this->password = '';
        $this->roleId = '';
        $this->status = 'active';
        $this->editingId = null;
        $this->error = '';
        $this->showForm = false;
    }

    public function editUser($id)
    {
        $user = User::find($id);
        if ($user) {
            $this->editingId = $user->id;
            $this->name = $user->name;
            $this->email = $user->email;
            $this->roleId = $user->roles->first()?->id;
            $this->status = $user->status ?? 'active';
            $this->showForm = true;
        }
    }

    public function saveUser()
    {
        $this->error = '';
        
        if (!$this->name || !$this->email || !$this->roleId) {
            $this->error = 'Name, Email and Role are required';
            return;
        }

        if ($this->password && strlen($this->password) < 6) {
            $this->error = 'Password must be at least 6 characters';
            return;
        }

        try {
            DB::beginTransaction();
            $companyId = session('active_company_id');
            $company = Company::find($companyId);
            
            if ($this->editingId) {
                $user = User::find($this->editingId);
                $user->update([
                    'name' => $this->name,
                    'status' => $this->status,
                ]);
                
                if ($this->password) {
                    $user->update(['password' => Hash::make($this->password)]);
                }
                
                if ($this->roleId) {
                    $role = Role::find($this->roleId);
                    if ($role) $user->syncRoles([$role]);
                }
                
                if ($company) {
                    DB::table('company_user')
                        ->where('user_id', $user->id)
                        ->where('company_id', $company->id)
                        ->update(['status' => $this->status]);
                }
            } else {
                if (User::where('email', $this->email)->exists()) {
                    $this->error = 'Email already exists';
                    DB::rollBack();
                    return;
                }

                $user = User::create([
                    'name' => $this->name,
                    'email' => $this->email,
                    'password' => Hash::make($this->password ?: 'password'),
                    'status' => $this->status,
                ]);
                
                if ($company) {
                    $user->companies()->attach($company->id, [
                        'role' => 'member',
                        'status' => $this->status
                    ]);
                }
                
                if ($this->roleId) {
                    $role = Role::find($this->roleId);
                    if ($role) $user->assignRole($role);
                }
            }
            
            DB::commit();
            $this->showForm = false;
            $this->resetForm();
            
        } catch (\Exception $e) {
            DB::rollBack();
            $this->error = 'Error: ' . $e->getMessage();
        }
    }

    public function deleteUser($id)
    {
        $user = User::find($id);
        if ($user) {
            $companyId = session('active_company_id');
            $user->companies()->detach($companyId);
            $user->delete();
        }
    }

    public function toggleStatus($id)
    {
        $user = User::find($id);
        if ($user) {
            $newStatus = $user->status === 'active' ? 'inactive' : 'active';
            $user->update(['status' => $newStatus]);
            
            $companyId = session('active_company_id');
            DB::table('company_user')
                ->where('user_id', $user->id)
                ->where('company_id', $companyId)
                ->update(['status' => $newStatus]);
        }
    }
}