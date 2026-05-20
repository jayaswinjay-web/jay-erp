<?php

namespace App\Livewire\Admin;

use App\Models\PromoCode;
use Livewire\Component;
use Livewire\WithPagination;

class PromoCodesTable extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = 'all';
    public $showForm = false;
    public $editId = null;
    public $showDeleteConfirm = false;
    public $deleteId = null;

    public $code = '';
    public $description = '';
    public $type = 'trial';
    public $max_uses = 1;
    public $email = '';
    public $company_name = '';
    public $expires_at = '';

    protected function getRules()
    {
        return [
            'code' => $this->editId ? 'nullable' : 'required' . '|string|max:255|unique:promo_codes,code',
            'description' => 'nullable|string|max:255',
            'type' => 'required|in:trial,enterprise,professional',
            'max_uses' => 'required|integer|min:1',
            'email' => 'nullable|email',
            'company_name' => 'nullable|string|max:255',
            'expires_at' => 'nullable|date',
        ];
    }

    public function render()
    {
        if (!auth()->user()->hasRole('Super Admin')) {
            abort(403, 'Super admin access required');
        }

        $query = PromoCode::query();

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('code', 'like', '%' . $this->search . '%')
                  ->orWhere('company_name', 'like', '%' . $this->search . '%')
                  ->orWhere('email', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->statusFilter !== 'all') {
            $query->where('status', $this->statusFilter);
        }

        $promoCodes = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('super-admin.promo-codes', [
            'promoCodes' => $promoCodes,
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
        $promo = PromoCode::findOrFail($id);
        $this->code = $promo->code;
        $this->description = $promo->description ?? '';
        $this->type = $promo->type;
        $this->max_uses = $promo->max_uses;
        $this->email = $promo->email ?? '';
        $this->company_name = $promo->company_name ?? '';
        $this->expires_at = $promo->expires_at ? $promo->expires_at->format('Y-m-d') : '';
        $this->showForm = true;
    }

    public function save()
    {
        $this->validate();

        if ($this->editId) {
            $promo = PromoCode::findOrFail($this->editId);
            $promo->update([
                'description' => $this->description,
                'type' => $this->type,
                'max_uses' => $this->max_uses,
                'email' => $this->email,
                'company_name' => $this->company_name,
                'expires_at' => $this->expires_at ? \Carbon\Carbon::parse($this->expires_at) : null,
            ]);
        } else {
            PromoCode::create([
                'code' => strtoupper($this->code),
                'description' => $this->description,
                'type' => $this->type,
                'max_uses' => $this->max_uses,
                'email' => $this->email,
                'company_name' => $this->company_name,
                'expires_at' => $this->expires_at ? \Carbon\Carbon::parse($this->expires_at) : null,
                'created_by' => auth()->id(),
                'status' => 'active',
            ]);
        }

        $this->showForm = false;
        session()->flash('message', 'Promo code saved successfully');
    }

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
        $this->showDeleteConfirm = true;
    }

    public function delete()
    {
        PromoCode::findOrFail($this->deleteId)->delete();
        $this->showDeleteConfirm = false;
        $this->deleteId = null;
    }

    public function resetForm()
    {
        $this->reset(['code', 'description', 'type', 'max_uses', 'email', 'company_name', 'expires_at', 'editId']);
        $this->type = 'trial';
        $this->max_uses = 1;
        $this->showForm = false;
    }
}