<?php

namespace App\Livewire\Finance;

use Livewire\Component;

class JournalEntryForm extends Component
{
    public $date;
    public $reference = '';
    public $description = '';
    public $amount = '';
    public $accountCode = '';

    protected $rules = [
        'date' => 'required|date',
        'reference' => 'required',
        'description' => 'required',
        'amount' => 'required|numeric|min:0',
        'accountCode' => 'required',
    ];

    public function save()
    {
        $this->validate();
        $this->dispatch('entry-saved');
        $this->reset(['date', 'reference', 'description', 'amount', 'accountCode']);
    }

    public function render()
    {
        return view('livewire.finance.journal-entry-form');
    }
}