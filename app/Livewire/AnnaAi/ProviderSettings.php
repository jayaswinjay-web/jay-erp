<?php

namespace App\Livewire\AnnaAi;

use App\Models\AnnaAiProvider;
use Livewire\Component;

class ProviderSettings extends Component
{
    public $providers = [];
    public $showForm = false;
    public $editId = null;
    public $name = '';
    public $type = 'openai';
    public $apiKey = '';
    public $apiUrl = '';
    public $model = '';
    public $isActive = true;
    public $isDefault = false;
    public $priority = 0;
    public $temperature = 0.7;
    public $maxTokens = 2000;

    protected $rules = [
        'name' => 'required|string|max:100',
        'type' => 'required|string',
        'apiKey' => 'nullable|string',
        'apiUrl' => 'nullable|url',
        'model' => 'nullable|string|max:100',
    ];

    public function mount()
    {
        $this->loadProviders();
    }

    public function loadProviders()
    {
        $this->providers = AnnaAiProvider::orderBy('priority')->get()->toArray();
    }

    public function create()
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function edit($id)
    {
        $provider = AnnaAiProvider::find($id);
        if (!$provider) return;

        $this->editId = $id;
        $this->name = $provider->name;
        $this->type = $provider->type;
        $this->apiKey = '';
        $this->apiUrl = $provider->api_url ?? '';
        $this->model = $provider->model ?? '';
        $this->isActive = $provider->is_active;
        $this->isDefault = $provider->is_default;
        $this->priority = $provider->priority;
        $config = $provider->config ?? [];
        $this->temperature = $config['temperature'] ?? 0.7;
        $this->maxTokens = $config['max_tokens'] ?? 2000;
        $this->showForm = true;
    }

    public function save()
    {
        $this->apiUrl = $this->apiUrl ?: null;
        $this->apiKey = $this->apiKey ?: '';

        $rules = $this->rules;
        if (!$this->editId) {
            $rules['apiKey'] = 'required|string';
        }
        if (in_array($this->type, ['custom', 'ollama', 'azure'])) {
            $rules['apiUrl'] = 'required|url';
        }
        $this->validate($rules);

        if ($this->isDefault) {
            AnnaAiProvider::where('is_default', true)->update(['is_default' => false]);
        }

        $data = [
            'name' => $this->name,
            'type' => $this->type,
            'api_url' => $this->apiUrl ?: null,
            'model' => $this->model ?: null,
            'is_active' => $this->isActive,
            'is_default' => $this->isDefault,
            'priority' => $this->priority,
            'config' => [
                'temperature' => $this->temperature,
                'max_tokens' => $this->maxTokens,
            ],
        ];

        if (!empty($this->apiKey)) {
            $data['api_key'] = $this->apiKey;
        }

        if ($this->editId) {
            AnnaAiProvider::find($this->editId)->update($data);
        } else {
            $data['key'] = str($this->name)->slug('_')->limit(50, '')->toString() . '_' . uniqid();
            AnnaAiProvider::create($data);
        }

        $this->resetForm();
        $this->loadProviders();
        session()->flash('success', 'AI provider saved successfully');
    }

    public function toggleActive($id)
    {
        $provider = AnnaAiProvider::find($id);
        if ($provider) {
            $provider->update(['is_active' => !$provider->is_active]);
            $this->loadProviders();
        }
    }

    public function setDefault($id)
    {
        AnnaAiProvider::where('is_default', true)->update(['is_default' => false]);
        $provider = AnnaAiProvider::find($id);
        if ($provider) {
            $provider->update(['is_default' => true, 'is_active' => true]);
            $this->loadProviders();
        }
    }

    public function delete($id)
    {
        AnnaAiProvider::find($id)?->delete();
        $this->loadProviders();
        session()->flash('success', 'AI provider deleted');
    }

    public function resetForm()
    {
        $this->showForm = false;
        $this->editId = null;
        $this->name = '';
        $this->type = 'openai';
        $this->apiKey = '';
        $this->apiUrl = '';
        $this->model = '';
        $this->isActive = false;
        $this->isDefault = false;
        $this->priority = 0;
        $this->temperature = 0.7;
        $this->maxTokens = 2000;
    }

    public function getAvailableProvidersProperty()
    {
        return app(\App\Services\AnnaAiAgentService::class)->getAvailableProviders();
    }

    public function render()
    {
        return view('livewire.anna-ai.provider-settings');
    }
}
