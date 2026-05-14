<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopesCompany;
use App\Http\Requests\Shift\StoreShiftRequest;
use App\Http\Requests\Shift\UpdateShiftRequest;
use App\Models\Shift;
use App\Services\ShiftService;
use Illuminate\Http\Request;

class ShiftController extends Controller
{
    use ScopesCompany;

    protected $shiftService;

    public function __construct(ShiftService $shiftService)
    {
        $this->shiftService = $shiftService;
    }

    public function index()
    {
        $company = $this->currentCompany();
        
        $shifts = Shift::where('company_id', $company->id)->paginate(20);
        return view('hr/shifts.index', compact('shifts'));
    }

    public function create()
    {
        
        return view('hr/shifts.create');
    }

    public function store(StoreShiftRequest $request)
    {
        $company = $this->currentCompany();
        
        $shift = $this->shiftService->create($company, $request->validated());
        return redirect()->route('shifts.index')->with('success', 'Shift created successfully');
    }

    public function show(Shift $shift)
    {
        
        return view('hr/shifts.show', compact('shift'));
    }

    public function edit(Shift $shift)
    {
        
        return view('hr/shifts.edit', compact('shift'));
    }

    public function update(UpdateShiftRequest $request, Shift $shift)
    {
        
        $this->shiftService->update($shift, $request->validated());
        return redirect()->route('shifts.index')->with('success', 'Shift updated successfully');
    }

    public function destroy(Shift $shift)
    {
        
        $shift->delete();
        return redirect()->route('shifts.index')->with('success', 'Shift deleted successfully');
    }
}
