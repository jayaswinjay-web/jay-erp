<?php

namespace App\Livewire\Admin;

use App\Models\Company;
use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class CompaniesTable extends Component
{
    use WithPagination;

    protected $layout = 'layouts.app';

    public $search = '';
    public $statusFilter = 'all';
    public $showForm = false;
    public $editId = null;
    public $showDeleteConfirm = false;
    public $deleteId = null;

    public $name = '';
    public $industry = '';
    public $company_size = '';
    public $email = '';
    public $phone = '';
    public $status = 'active';

    protected $rules = [
        'name' => 'required|string|max:255',
        'industry' => 'nullable|string|max:100',
        'company_size' => 'nullable|string|max:20',
        'email' => 'nullable|email',
        'phone' => 'nullable|string|max:20',
        'status' => 'required|in:active,inactive,suspended',
    ];

    public function render()
    {
        if (!auth()->user()->hasRole('Super Admin')) {
            abort(403, 'Super admin access required');
        }

        $query = Company::query()->withCount('users');

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('email', 'like', '%' . $this->search . '%')
                  ->orWhere('industry', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->statusFilter !== 'all') {
            $query->where('status', $this->statusFilter);
        }

        $companies = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('super-admin.companies', [
            'companies' => $companies,
        ]);
    }

    public function openCreate()
    {
        $this->resetForm();
        $this->showForm = true;
        $this->editId = null;
    }

    public function openEdit($id)
    {
        $this->editId = $id;
        $company = Company::findOrFail($id);
        $this->name = $company->name;
        $this->industry = $company->industry ?? '';
        $this->company_size = $company->company_size ?? '';
        $this->email = $company->email ?? '';
        $this->phone = $company->phone ?? '';
        $this->status = $company->status;
        $this->showForm = true;
    }

    public function save()
    {
        $this->validate();

        if ($this->editId) {
            $company = Company::findOrFail($this->editId);
            $company->update([
                'name' => $this->name,
                'industry' => $this->industry,
                'company_size' => $this->company_size,
                'email' => $this->email,
                'phone' => $this->phone,
                'status' => $this->status,
            ]);
        }

        $this->showForm = false;
        $this->dispatch('notify', 'Company updated successfully');
    }

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
        $this->showDeleteConfirm = true;
    }

    public function delete()
    {
        Company::findOrFail($this->deleteId)->delete();
        $this->showDeleteConfirm = false;
        $this->deleteId = null;
        $this->dispatch('notify', 'Company deleted');
    }

    public function resetForm()
    {
        $this->reset(['name', 'industry', 'company_size', 'email', 'phone', 'status', 'editId']);
        $this->status = 'active';
        $this->showForm = false;
    }
}