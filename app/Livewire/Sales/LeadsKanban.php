<?php

namespace App\Livewire\Sales;

use Livewire\Component;
use App\Models\Lead;

class LeadsKanban extends Component
{
    public $stages = ['new', 'contacted', 'qualified', 'proposal', 'won', 'lost'];
    
    public $leads = [];

    public function mount()
    {
        $this->loadLeads();
    }

    public function loadLeads()
    {
        $companyId = session('active_company_id');
        $query = Lead::query()->where('company_id', $companyId)->orderBy('created_at', 'desc');
        
        foreach ($this->stages as $stage) {
            $this->leads[$stage] = (clone $query)->where('status', $stage)->get(['id', 'name', 'company_name', 'estimated_value', 'status']);
        }
    }

    public function moveLead($leadId, $newStage)
    {
        $lead = Lead::where('id', $leadId)->where('company_id', session('active_company_id'))->first();
        if ($lead) {
            $lead->status = $newStage;
            $lead->save();
            $this->loadLeads();
        }
    }

    public function render()
    {
        return view('livewire.sales.leads-kanban');
    }
}
