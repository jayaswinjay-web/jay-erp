<?php

namespace App\Livewire\HR;

use Livewire\Component;

class EmployeeForm extends Component
{
    public $employeeId = null;
    public $name = '';
    public $email = '';
    public $phone = '';
    public $department = '';
    public $position = '';
    public $salary = '';

    protected $rules = [
        'name' => 'required|min:2',
        'email' => 'required|email',
        'phone' => 'nullable',
        'department' => 'required',
        'position' => 'required',
        'salary' => 'nullable|numeric|min:0',
    ];

    public function save()
    {
        $this->validate();
        $this->dispatch('employee-saved');
        $this->reset(['name', 'email', 'phone', 'department', 'position', 'salary']);
    }

    public function render()
    {
        return view('livewire.hr.employee-form');
    }
}