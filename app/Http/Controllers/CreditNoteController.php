<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopesCompany;
use App\Http\Requests\CreditNote\StoreCreditNoteRequest;
use App\Http\Requests\CreditNote\UpdateCreditNoteRequest;
use App\Models\CreditNote;
use App\Services\CreditNoteService;
use Illuminate\Http\Request;

class CreditNoteController extends Controller
{
    use ScopesCompany;

    protected $creditNoteService;

    public function __construct(CreditNoteService $creditNoteService)
    {
        $this->creditNoteService = $creditNoteService;
    }

    public function index()
    {
        $company = $this->currentCompany();
        
        $creditNotes = CreditNote::where('company_id', $company->id)->paginate(20);
        return view('sales/credit-notes.index', compact('creditNotes'));
    }

    public function create()
    {
        
        return view('sales/credit-notes.create');
    }

    public function store(StoreCreditNoteRequest $request)
    {
        $company = $this->currentCompany();
        
        $creditNote = $this->creditNoteService->create($company, $request->validated());
        return redirect()->route('credit-notes.index')->with('success', 'Credit note created successfully');
    }

    public function show(CreditNote $creditNote)
    {
        
        return view('sales/credit-notes.show', compact('creditNote'));
    }

    public function edit(CreditNote $creditNote)
    {
        
        return view('sales/credit-notes.edit', compact('creditNote'));
    }

    public function update(UpdateCreditNoteRequest $request, CreditNote $creditNote)
    {
        
        $this->creditNoteService->update($creditNote, $request->validated());
        return redirect()->route('credit-notes.index')->with('success', 'Credit note updated successfully');
    }

    public function destroy(CreditNote $creditNote)
    {
        
        $creditNote->delete();
        return redirect()->route('credit-notes.index')->with('success', 'Credit note deleted successfully');
    }
}
