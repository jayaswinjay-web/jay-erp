<?php

namespace App\Livewire\HR;

use Livewire\Component;

class PayrollRun extends Component
{
    public $payrolls = [];

    public function mount()
    {
        $this->payrolls = [
            ['id' => 1, 'period' => 'April 2026', 'total' => 150000, 'status' => 'processed'],
            ['id' => 2, 'period' => 'March 2026', 'total' => 145000, 'status' => 'processed'],
        ];
    }

    public function render()
    {
        return view('livewire.hr.payroll-run');
    }
}