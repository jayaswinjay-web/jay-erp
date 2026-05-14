<?php

namespace App\Livewire\HR;

use Livewire\Component;

class OrgChart extends Component
{
    public $employees = [];

    public function mount()
    {
        $this->employees = [
            ['id' => 1, 'name' => 'John Doe', 'position' => 'CEO', 'reports_to' => null],
            ['id' => 2, 'name' => 'Jane Smith', 'position' => 'Sales Manager', 'reports_to' => 1],
            ['id' => 3, 'name' => 'Bob Wilson', 'position' => 'HR Manager', 'reports_to' => 1],
        ];
    }

    public function render()
    {
        return view('livewire.hr.org-chart');
    }
}