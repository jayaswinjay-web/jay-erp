<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopesCompany;
use App\Http\Requests\IntegrationConfig\StoreIntegrationConfigRequest;
use App\Http\Requests\IntegrationConfig\UpdateIntegrationConfigRequest;
use App\Models\IntegrationConfig;
use App\Services\IntegrationConfigService;
use Illuminate\Http\Request;

class IntegrationConfigController extends Controller
{
    use ScopesCompany;

    protected $integrationConfigService;

    public function __construct(IntegrationConfigService $integrationConfigService)
    {
        $this->integrationConfigService = $integrationConfigService;
    }

    public function index()
    {
        $company = $this->currentCompany();
        
        $configs = IntegrationConfig::where('company_id', $company->id)->paginate(20);
        return view('settings/integration-configs.index', compact('configs'));
    }

    public function create()
    {
        
        return view('settings/integration-configs.create');
    }

    public function store(StoreIntegrationConfigRequest $request)
    {
        $company = $this->currentCompany();
        
        $config = $this->integrationConfigService->create($company, $request->validated());
        return redirect()->route('integration-configs.index')->with('success', 'Integration created successfully');
    }

    public function show(IntegrationConfig $integrationConfig)
    {
        
        return view('settings/integration-configs.show', compact('integrationConfig'));
    }

    public function edit(IntegrationConfig $integrationConfig)
    {
        
        return view('settings/integration-configs.edit', compact('integrationConfig'));
    }

    public function update(UpdateIntegrationConfigRequest $request, IntegrationConfig $integrationConfig)
    {
        
        $this->integrationConfigService->update($integrationConfig, $request->validated());
        return redirect()->route('integration-configs.index')->with('success', 'Integration updated successfully');
    }

    public function destroy(IntegrationConfig $integrationConfig)
    {
        
        $integrationConfig->delete();
        return redirect()->route('integration-configs.index')->with('success', 'Integration deleted successfully');
    }
}
