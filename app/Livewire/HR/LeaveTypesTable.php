<?php

namespace App\Livewire\Hr;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\LeaveType;
use Illuminate\Support\Str;

class LeaveTypesTable extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = '';
    public $showForm = false;
    public $editId = null;
    public $name = '';
    public $code = '';
    public $color = '#6366f1';
    public $isPaid = true;
    public $accrualRate = 0;
    public $maxCarryForward = 0;
    public $requiresApproval = true;
    public $deleteId = null;
    public $showDeleteConfirm = false;

    protected function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:leave_types,code,' . $this->editId,
            'color' => 'nullable|string|max:20',
            'isPaid' => 'boolean',
            'accrualRate' => 'nullable|numeric|min:0',
            'maxCarryForward' => 'nullable|integer|min:0',
            'requiresApproval' => 'boolean',
        ];
    }

    public function openCreate()
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function openEdit($id)
    {
        $leaveType = LeaveType::find($id);
        if ($leaveType) {
            $this->editId = $leaveType->id;
            $this->name = $leaveType->name ?? '';
            $this->code = $leaveType->code ?? '';
            $this->color = $leaveType->color ?? '#6366f1';
            $this->isPaid = $leaveType->is_paid ?? true;
            $this->accrualRate = $leaveType->accrual_rate ?? 0;
            $this->maxCarryForward = $leaveType->max_carry_forward ?? 0;
            $this->requiresApproval = $leaveType->requires_approval ?? true;
            $this->showForm = true;
        }
    }

    public function save()
    {
        $this->validate();
        $data = [
            'company_id' => session('active_company_id'),
            'name' => $this->name,
            'code' => $this->code,
            'color' => $this->color,
            'is_paid' => $this->isPaid,
            'accrual_rate' => $this->accrualRate,
            'max_carry_forward' => $this->maxCarryForward,
            'requires_approval' => $this->requiresApproval,
        ];
        if ($this->editId) {
            LeaveType::find($this->editId)->update($data);
            session()->flash('success', 'Leave type updated successfully');
        } else {
            $data['id'] = (string) Str::uuid();
            LeaveType::create($data);
            session()->flash('success', 'Leave type created successfully');
        }
        $this->resetForm();
        $this->showForm = false;
    }

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
        $this->showDeleteConfirm = true;
    }

    public function delete()
    {
        if ($this->deleteId) {
            LeaveType::find($this->deleteId)->delete();
            session()->flash('success', 'Leave type deleted successfully');
        }
        $this->showDeleteConfirm = false;
        $this->deleteId = null;
    }

    public function resetForm()
    {
        $this->editId = null;
        $this->name = '';
        $this->code = '';
        $this->color = '#6366f1';
        $this->isPaid = true;
        $this->accrualRate = 0;
        $this->maxCarryForward = 0;
        $this->requiresApproval = true;
        $this->showForm = false;
    }

    public function render()
    {
        $query = LeaveType::query();
        $companyId = session('active_company_id');
        if ($companyId) {
            $query->where('company_id', $companyId);
        }
        if ($this->search) {
            $query->where(function($q) {
                $q->where('name', 'like', '%'.$this->search.'%')
                  ->orWhere('code', 'like', '%'.$this->search.'%');
            });
        }
        $leaveTypes = $query->latest()->paginate(20);
        return view('livewire.hr.leave-types-table', ['leaveTypes' => $leaveTypes]);
    }
}
