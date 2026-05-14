<?php

namespace App\Livewire\HR;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Employee;

class EmployeesTable extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = '';
    public $showForm = false;
    public $editId = null;
    public $employeeNumber = '';
    public $firstName = '';
    public $lastName = '';
    public $email = '';
    public $phone = '';
    public $dateOfBirth = '';
    public $gender = 'male';
    public $maritalStatus = 'single';
    public $address1 = '';
    public $city = '';
    public $state = '';
    public $department = '';
    public $designation = '';
    public $employmentType = 'full_time';
    public $joinDate = '';
    public $basicSalary = 0;
    public $bankName = '';
    public $bankAccountNumber = '';
    public $postalCode = '';
    public $country = '';
    public $emergencyContactName = '';
    public $emergencyContactPhone = '';
    public $status = 'active';
    public $deleteId = null;
    public $showDeleteConfirm = false;

    protected function rules()
    {
        return [
            'employeeNumber' => 'required|string|max:50',
            'firstName' => 'required|string|max:100',
            'lastName' => 'required|string|max:100',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'dateOfBirth' => 'nullable|date',
            'gender' => 'nullable|in:male,female,other',
            'maritalStatus' => 'nullable|in:single,married,divorced,widowed',
            'address1' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'department' => 'nullable|string|max:100',
            'designation' => 'nullable|string|max:100',
            'employmentType' => 'required|in:full_time,part_time,contract,intern',
            'joinDate' => 'required|date',
            'basicSalary' => 'required|numeric|min:0',
            'bankName' => 'nullable|string|max:100',
            'bankAccountNumber' => 'nullable|string|max:50',
            'postalCode' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:100',
            'emergencyContactName' => 'nullable|string|max:255',
            'emergencyContactPhone' => 'nullable|string|max:20',
            'status' => 'required|in:active,inactive,terminated',
        ];
    }

    public function openCreate()
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function openEdit($id)
    {
        $employee = Employee::find($id);
        if ($employee) {
            $this->editId = $employee->id;
            $this->employeeNumber = $employee->employee_number ?? '';
            $this->firstName = $employee->first_name ?? '';
            $this->lastName = $employee->last_name ?? '';
            $this->email = $employee->email ?? '';
            $this->phone = $employee->phone ?? '';
            $this->dateOfBirth = $employee->date_of_birth ? $employee->date_of_birth->format('Y-m-d') : '';
            $this->gender = $employee->gender ?? 'male';
            $this->maritalStatus = $employee->marital_status ?? 'single';
            $this->address1 = $employee->address_line1 ?? '';
            $this->city = $employee->city ?? '';
            $this->state = $employee->state ?? '';
            $this->department = $employee->department_id ?? '';
            $this->designation = $employee->designation ?? '';
            $this->employmentType = $employee->employment_type ?? 'full_time';
            $this->joinDate = $employee->join_date ? $employee->join_date->format('Y-m-d') : '';
            $this->basicSalary = $employee->basic_salary ?? 0;
            $this->bankName = $employee->bank_name ?? '';
            $this->bankAccountNumber = $employee->bank_account_number ?? '';
            $this->postalCode = $employee->postal_code ?? '';
            $this->country = $employee->country ?? '';
            $this->emergencyContactName = $employee->emergency_contact_name ?? '';
            $this->emergencyContactPhone = $employee->emergency_contact_phone ?? '';
            $this->status = $employee->status ?? 'active';
            $this->showForm = true;
        }
    }

    public function save()
    {
        $this->validate();
        $data = [
            'company_id' => session('active_company_id'),
            'employee_number' => $this->employeeNumber,
            'first_name' => $this->firstName,
            'last_name' => $this->lastName,
            'email' => $this->email,
            'phone' => $this->phone,
            'date_of_birth' => $this->dateOfBirth ?: null,
            'gender' => $this->gender,
            'marital_status' => $this->maritalStatus,
            'address_line1' => $this->address1,
            'city' => $this->city,
            'state' => $this->state,
            'designation' => $this->designation,
            'employment_type' => $this->employmentType,
            'join_date' => $this->joinDate,
            'basic_salary' => $this->basicSalary,
            'bank_name' => $this->bankName,
            'bank_account_number' => $this->bankAccountNumber,
            'postal_code' => $this->postalCode,
            'country' => $this->country,
            'emergency_contact_name' => $this->emergencyContactName,
            'emergency_contact_phone' => $this->emergencyContactPhone,
            'status' => $this->status,
        ];
        if ($this->editId) {
            Employee::find($this->editId)->update($data);
            session()->flash('success', 'Employee updated successfully');
        } else {
            Employee::create($data);
            session()->flash('success', 'Employee created successfully');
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
            Employee::find($this->deleteId)->delete();
            session()->flash('success', 'Employee deleted successfully');
        }
        $this->showDeleteConfirm = false;
        $this->deleteId = null;
    }

    public function resetForm()
    {
        $this->editId = null;
        $this->employeeNumber = '';
        $this->firstName = '';
        $this->lastName = '';
        $this->email = '';
        $this->phone = '';
        $this->dateOfBirth = '';
        $this->gender = 'male';
        $this->maritalStatus = 'single';
        $this->address1 = '';
        $this->city = '';
        $this->state = '';
        $this->department = '';
        $this->designation = '';
        $this->employmentType = 'full_time';
        $this->joinDate = '';
        $this->basicSalary = 0;
        $this->bankName = '';
        $this->bankAccountNumber = '';
        $this->postalCode = '';
        $this->country = '';
        $this->emergencyContactName = '';
        $this->emergencyContactPhone = '';
        $this->status = 'active';
        $this->showForm = false;
    }

    public function render()
    {
        $query = Employee::query();
        $companyId = session('active_company_id'); if ($companyId) {
            $query->where('company_id', session('active_company_id'));
        }
        if ($this->search) {
            $query->where(function($q) {
                $q->where('first_name', 'like', '%'.$this->search.'%')
                  ->orWhere('last_name', 'like', '%'.$this->search.'%')
                  ->orWhere('employee_number', 'like', '%'.$this->search.'%')
                  ->orWhere('email', 'like', '%'.$this->search.'%');
            });
        }
        if ($this->statusFilter) {
            $query->where('status', $this->statusFilter);
        }
        $employees = $query->latest()->paginate(20);
        return view('livewire.hr.employees-table', ['employees' => $employees]);
    }
}
