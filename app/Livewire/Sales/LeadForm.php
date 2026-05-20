<?php

namespace App\Livewire\Sales;

use Livewire\Component;
use App\Models\Lead;

class LeadForm extends Component
{
    public $leadId = null;
    public $name = '';
    public $companyName = '';
    public $email = '';
    public $phone = '';
    public $source = 'web';
    public $priority = 'medium';
    public $status = 'new';
    public $estimatedValue = '';
    public $notes = '';

    protected $rules = [
        'name' => 'required|min:2',
        'companyName' => 'required|min:2',
        'email' => 'required|email',
        'phone' => 'nullable',
        'source' => 'required|in:web,referral,cold_call,social,existing_customer,other',
        'priority' => 'required|in:low,medium,high,urgent',
        'status' => 'required|in:new,contacted,qualified,proposal,won,lost',
        'estimatedValue' => 'nullable|numeric',
        'notes' => 'nullable|string',
    ];

    public function mount($leadId = null)
    {
        if ($leadId) {
            $this->leadId = $leadId;
            $lead = Lead::where('id', $leadId)->where('company_id', session('active_company_id'))->first();
            if ($lead) {
                $this->name = $lead->name;
                $this->companyName = $lead->company_name;
                $this->email = $lead->email;
                $this->phone = $lead->phone;
                $this->source = $lead->source;
                $this->priority = $lead->priority;
                $this->status = $lead->status;
                $this->estimatedValue = $lead->estimated_value;
                $this->notes = $lead->notes;
            }
        }
    }

    public function save()
    {
        $this->validate();
        $data = [
            'company_id' => session('active_company_id'),
            'name' => $this->name,
            'company_name' => $this->companyName,
            'email' => $this->email,
            'phone' => $this->phone,
            'source' => $this->source,
            'priority' => $this->priority,
            'status' => $this->status,
            'estimated_value' => $this->estimatedValue,
            'notes' => $this->notes,
            'updated_by' => auth()->id(),
        ];
        if ($this->leadId) {
            Lead::where('id', $this->leadId)->where('company_id', session('active_company_id'))->update($data);
            session()->flash('success', 'Lead updated successfully');
        } else {
            $data['id'] = (string)\Illuminate\Support\Str::ulid();
            $data['created_by'] = auth()->id();
            Lead::create($data);
            session()->flash('success', 'Lead created successfully');
        }
        $this->dispatch('lead-saved');
        $this->reset(['name', 'companyName', 'email', 'phone', 'source', 'priority', 'status', 'estimatedValue', 'notes']);
    }

    public function render()
    {
        return view('livewire.sales.lead-form');
    }
}
