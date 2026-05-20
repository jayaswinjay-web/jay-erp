<?php

namespace App\Livewire\Finance;

use Livewire\Component;
use Livewire\WithPagination;

class JournalEntriesTable extends Component
{
    use WithPagination;

    public $search = '';
    public $perPage = 10;

    public function render()
    {
        $companyId = session('active_company_id');
        $query = \App\Models\JournalEntry::query();
        
        if ($companyId) {
            $query->where('company_id', $companyId);
        }
        
        if ($this->search) {
            $query->where(function($q) {
                $q->where('entry_number', 'like', '%'.$this->search.'%')
                  ->orWhere('description', 'like', '%'.$this->search.'%');
            });
        }
        
        $entries = $query->latest()->paginate($this->perPage);
        return view('livewire.finance.journal-entries-table', ['entries' => $entries]);
    }
}