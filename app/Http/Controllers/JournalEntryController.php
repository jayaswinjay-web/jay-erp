<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopesCompany;
use App\Http\Requests\JournalEntry\StoreJournalEntryRequest;
use App\Http\Requests\JournalEntry\UpdateJournalEntryRequest;
use App\Models\JournalEntry;
use App\Services\JournalEntryService;
use Illuminate\Http\Request;

class JournalEntryController extends Controller
{
    use ScopesCompany;

    protected $journalEntryService;

    public function __construct(JournalEntryService $journalEntryService)
    {
        $this->journalEntryService = $journalEntryService;
    }

    public function index()
    {
        $company = $this->currentCompany();
        
        $query = JournalEntry::query();
        if ($company) {
            $query->where('company_id', $company->id);
        }
        $entries = $query->paginate(20);
        
        return view('finance/journal-entries.index', compact('entries'));
    }

    public function create()
    {
        
        return view('finance/journal-entries.create');
    }

    public function store(StoreJournalEntryRequest $request)
    {
        $company = $this->currentCompany();
        
        $entry = $this->journalEntryService->create($company, $request->validated());
        return redirect()->route('journal-entries.index')->with('success', 'Journal entry created successfully');
    }

    public function show(JournalEntry $journalEntry)
    {
        
        return view('finance/journal-entries.show', compact('journalEntry'));
    }

    public function edit(JournalEntry $journalEntry)
    {
        
        return view('finance/journal-entries.edit', compact('journalEntry'));
    }

    public function update(UpdateJournalEntryRequest $request, JournalEntry $journalEntry)
    {
        
        $this->journalEntryService->update($journalEntry, $request->validated());
        return redirect()->route('journal-entries.index')->with('success', 'Journal entry updated successfully');
    }

    public function destroy(JournalEntry $journalEntry)
    {
        
        $journalEntry->delete();
        return redirect()->route('journal-entries.index')->with('success', 'Journal entry deleted successfully');
    }

    public function post(JournalEntry $journalEntry)
    {
        
        $this->journalEntryService->post($journalEntry);
        return redirect()->route('journal-entries.index')->with('success', 'Journal entry posted');
    }

    public function trialBalance()
    {
        $company = $this->currentCompany();
        
        $data = $this->journalEntryService->trialBalance($company);
        return view('finance/journal-entries.trial-balance', compact('data'));
    }

    public function profitAndLoss()
    {
        $company = $this->currentCompany();
        
        $data = $this->journalEntryService->profitAndLoss($company);
        return view('finance/journal-entries.profit-and-loss', compact('data'));
    }

    public function balanceSheet()
    {
        $company = $this->currentCompany();
        
        $data = $this->journalEntryService->balanceSheet($company);
        return view('finance/journal-entries.balance-sheet', compact('data'));
    }

    public function cashFlow()
    {
        $company = $this->currentCompany();
        
        $data = $this->journalEntryService->cashFlow($company);
        return view('finance/journal-entries.cash-flow', compact('data'));
    }
}
