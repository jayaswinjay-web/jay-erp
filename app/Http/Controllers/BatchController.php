<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopesCompany;
use App\Http\Requests\Batch\StoreBatchRequest;
use App\Http\Requests\Batch\UpdateBatchRequest;
use App\Models\Batch;
use App\Services\BatchService;
use Illuminate\Http\Request;

class BatchController extends Controller
{
    use ScopesCompany;

    protected $batchService;

    public function __construct(BatchService $batchService)
    {
        $this->batchService = $batchService;
    }

    public function index()
    {
        $company = $this->currentCompany();
        
        $batches = Batch::where('company_id', $company->id)->paginate(20);
        return view('inventory/batches.index', compact('batches'));
    }

    public function create()
    {
        
        return view('inventory/batches.create');
    }

    public function store(StoreBatchRequest $request)
    {
        $company = $this->currentCompany();
        
        $batch = $this->batchService->create($company, $request->validated());
        return redirect()->route('batches.index')->with('success', 'Batch created successfully');
    }

    public function show(Batch $batch)
    {
        
        return view('inventory/batches.show', compact('batch'));
    }

    public function edit(Batch $batch)
    {
        
        return view('inventory/batches.edit', compact('batch'));
    }

    public function update(UpdateBatchRequest $request, Batch $batch)
    {
        
        $this->batchService->update($batch, $request->validated());
        return redirect()->route('batches.index')->with('success', 'Batch updated successfully');
    }

    public function destroy(Batch $batch)
    {
        
        $batch->delete();
        return redirect()->route('batches.index')->with('success', 'Batch deleted successfully');
    }
}
