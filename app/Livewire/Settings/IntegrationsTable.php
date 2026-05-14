<?php

namespace App\Livewire\Settings;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\IntegrationConfig;

class IntegrationsTable extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = '';
    public $showForm = false;
    public $editId = null;
    public $name;
    public $provider;
    public $apiKey;
    public $apiSecret;
    public $webhookUrl;
    public $config;
    public $isActive = true;
    public $error;
    public $deleteId = null;
    public $showDeleteConfirm = false;

    protected function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'provider' => 'required|string',
        ];
    }

    public function updatingSearch() { $this->resetPage(); }

    public function openCreate()
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function openEdit($id)
    {
        $ic = IntegrationConfig::findOrFail($id);
        $this->editId = $id;
        $this->name = $ic->name;
        $this->provider = $ic->provider;
        $this->webhookUrl = $ic->webhook_url;
        $this->config = is_string($ic->config) ? $ic->config : json_encode($ic->config ?? []);
        $this->isActive = $ic->is_active;
        $this->showForm = true;
    }

    public function resetForm()
    {
        $this->editId = null;
        $this->name = null;
        $this->provider = null;
        $this->apiKey = null;
        $this->apiSecret = null;
        $this->webhookUrl = null;
        $this->config = null;
        $this->isActive = true;
        $this->error = null;
        $this->showForm = false;
        $this->resetValidation();
    }

    public function save()
    {
        $this->validate();
        try {
            $data = [
                'name' => $this->name,
                'integration_type' => $this->provider,
                'provider' => $this->provider,
                'api_key' => $this->apiKey,
                'api_secret' => $this->apiSecret,
                'webhook_url' => $this->webhookUrl,
                'config' => $this->config ? json_decode($this->config, true) : [],
                'is_active' => $this->isActive,
            ];
            if ($this->editId) {
                IntegrationConfig::where('id', $this->editId)->update($data);
                session()->flash('success', 'Integration updated successfully');
            } else {
                IntegrationConfig::create(array_merge($data, [
                    'id' => (string)\Illuminate\Support\Str::uuid(),
                    'company_id' => session('active_company_id'),
                ]));
                session()->flash('success', 'Integration created successfully');
            }
            $this->resetForm();
        } catch (\Exception $e) {
            $this->error = $e->getMessage();
        }
    }

    public function toggleStatus($id)
    {
        $ic = IntegrationConfig::findOrFail($id);
        $ic->is_active = !$ic->is_active;
        $ic->save();
    }

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
        $this->showDeleteConfirm = true;
    }

    public function delete()
    {
        if ($this->deleteId) {
            IntegrationConfig::findOrFail($this->deleteId)->delete();
            session()->flash('success', 'Integration deleted successfully');
        }
        $this->showDeleteConfirm = false;
        $this->deleteId = null;
    }

    public function render()
    {
        $query = IntegrationConfig::query();
        if ($this->search) {
            $query->where('name', 'like', '%'.$this->search.'%')
                  ->orWhere('provider', 'like', '%'.$this->search.'%');
        }
        if ($this->statusFilter !== '') {
            $query->where('is_active', $this->statusFilter === 'active');
        }
        $integrations = $query->latest()->paginate(20);
        return view('livewire.settings.integrations-table', compact('integrations'));
    }
}
