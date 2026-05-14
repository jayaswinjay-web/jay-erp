<?php

namespace App\Livewire\Sales;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Lead;

class LeadsTable extends Component
{
    use WithPagination;

    protected function getListeners()
    {
        return [
            'anna-data-changed' => '$refresh',
        ];
    }

    public $search = '';
    public $statusFilter = '';
    public $showForm = false;
    public $editId = null;
    public $leadName = '';
    public $leadEmail = '';
    public $leadPhone = '';
    public $leadCompany = '';
    public $leadStatus = 'new';
    public $leadValue = 0;
    public $leadNotes = '';
    public $deleteId = null;
    public $showDeleteConfirm = false;

    protected function rules()
    {
        return [
            'leadName' => 'required|string|max:255',
            'leadEmail' => 'required|email|max:255',
            'leadPhone' => 'nullable|string|max:20',
            'leadCompany' => 'nullable|string|max:255',
            'leadStatus' => 'required|in:new,contacted,qualified,proposal,won,lost',
            'leadValue' => 'required|numeric|min:0',
        ];
    }

    public function openCreate()
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function openEdit($id)
    {
        $lead = Lead::find($id);
        if ($lead) {
            $this->editId = $lead->id;
            $this->leadName = $lead->name ?? '';
            $this->leadEmail = $lead->email ?? '';
            $this->leadPhone = $lead->phone ?? '';
            $this->leadCompany = $lead->company_name ?? '';
            $this->leadStatus = $lead->status ?? 'new';
            $this->leadValue = $lead->estimated_value ?? 0;
            $this->leadNotes = $lead->notes ?? '';
            $this->showForm = true;
        }
    }

    public function save()
    {
        $this->validate();
        $companyId = session('active_company_id');
        
        $data = [
            'company_id' => $companyId,
            'name' => $this->leadName,
            'email' => $this->leadEmail,
            'phone' => $this->leadPhone,
            'company_name' => $this->leadCompany,
            'source' => 'web',
            'status' => $this->leadStatus,
            'estimated_value' => $this->leadValue,
            'notes' => $this->leadNotes,
        ];
        if ($this->editId) {
            Lead::find($this->editId)->update($data);
            session()->flash('success', 'Lead updated successfully');
        } else {
            Lead::create($data);
            session()->flash('success', 'Lead created successfully');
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
            Lead::find($this->deleteId)->delete();
            session()->flash('success', 'Lead deleted successfully');
        }
        $this->showDeleteConfirm = false;
        $this->deleteId = null;
    }

    public function resetForm()
    {
        $this->editId = null;
        $this->leadName = '';
        $this->leadEmail = '';
        $this->leadPhone = '';
        $this->leadCompany = '';
        $this->leadStatus = 'new';
        $this->leadValue = 0;
        $this->leadNotes = '';
        $this->showForm = false;
    }

    public function render()
    {
        $companyId = session('active_company_id');
        $query = Lead::query();
        
        if ($companyId) {
            $query->where('company_id', $companyId);
        }
        
        if ($this->search) {
            $query->where(function($q) {
                $q->where('name', 'like', '%'.$this->search.'%')
                  ->orWhere('email', 'like', '%'.$this->search.'%');
            });
        }
        if ($this->statusFilter) {
            $query->where('status', $this->statusFilter);
        }
        $leads = $query->latest()->paginate(20);
        return view('livewire.sales.leads-table', ['leads' => $leads]);
    }
}
