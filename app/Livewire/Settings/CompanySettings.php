<?php

namespace App\Livewire\Settings;

use Livewire\Component;
use App\Models\CompanySetting;
use App\Models\Company;

class CompanySettings extends Component
{
    public $companyName = '';
    public $email = '';
    public $phone = '';
    public $address = '';
    public $city = '';
    public $state = '';
    public $country = '';
    public $website = '';
    public $taxNumber = '';
    public $registrationNumber = '';

    public function mount()
    {
        $companyId = session('active_company_id');
        if ($companyId) {
            $company = Company::find($companyId);
            if ($company) {
                $this->companyName = $company->name ?? '';
                $this->email = $company->email ?? '';
                $this->phone = $company->phone ?? '';
                $this->address = $company->address ?? '';
                $this->city = $company->city ?? '';
                $this->state = $company->state ?? '';
                $this->country = $company->country ?? '';
                $this->website = $company->website ?? '';
                $this->taxNumber = $company->tax_number ?? '';
                $this->registrationNumber = $company->registration_number ?? '';
            }
        }
    }

    public function save()
    {
        $this->validate([
            'companyName' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'website' => 'nullable|url|max:255',
            'taxNumber' => 'nullable|string|max:100',
            'registrationNumber' => 'nullable|string|max:100',
        ]);

        $companyId = session('active_company_id');
        $company = Company::find($companyId);
        if ($company) {
            $company->update([
                'name' => $this->companyName,
                'email' => $this->email,
                'phone' => $this->phone,
                'address' => $this->address,
                'city' => $this->city,
                'state' => $this->state,
                'country' => $this->country,
                'website' => $this->website,
                'tax_number' => $this->taxNumber,
                'registration_number' => $this->registrationNumber,
            ]);
            session()->flash('success', 'Company settings updated successfully');
        }
    }

    public function render()
    {
        return view('livewire.settings.company-settings');
    }
}
