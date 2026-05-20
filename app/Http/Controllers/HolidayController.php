<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopesCompany;
use App\Http\Requests\Holiday\StoreHolidayRequest;
use App\Http\Requests\Holiday\UpdateHolidayRequest;
use App\Models\Holiday;
use App\Services\HolidayService;
use Illuminate\Http\Request;

class HolidayController extends Controller
{
    use ScopesCompany;

    protected $holidayService;

    public function __construct(HolidayService $holidayService)
    {
        $this->holidayService = $holidayService;
    }

    public function index()
    {
        $company = $this->currentCompany();
        
        $holidays = Holiday::where('company_id', $company->id)->paginate(20);
        return view('hr/holidays.index', compact('holidays'));
    }

    public function create()
    {
        
        return view('hr/holidays.create');
    }

    public function store(StoreHolidayRequest $request)
    {
        $company = $this->currentCompany();
        
        $holiday = $this->holidayService->create($company, $request->validated());
        return redirect()->route('holidays.index')->with('success', 'Holiday created successfully');
    }

    public function show(Holiday $holiday)
    {
        
        return view('hr/holidays.show', compact('holiday'));
    }

    public function edit(Holiday $holiday)
    {
        
        return view('hr/holidays.edit', compact('holiday'));
    }

    public function update(UpdateHolidayRequest $request, Holiday $holiday)
    {
        
        $this->holidayService->update($holiday, $request->validated());
        return redirect()->route('holidays.index')->with('success', 'Holiday updated successfully');
    }

    public function destroy(Holiday $holiday)
    {
        
        $holiday->delete();
        return redirect()->route('holidays.index')->with('success', 'Holiday deleted successfully');
    }
}
