@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
@php
$companyId = session('active_company_id');
$company = \App\Models\Company::find($companyId);
$user = auth()->user();
$employee = \App\Models\Employee::where('company_id', $companyId)->where('user_id', $user->id)->first();
$department = $employee?->department;

// Greeting based on time
$hour = now()->hour;
if ($hour < 12) $greeting = 'Good morning';
elseif ($hour < 17) $greeting = 'Good afternoon';
else $greeting = 'Good evening';
@endphp

<div class="p-6">
    <!-- Greeting Banner -->
    <div class="bg-gradient-to-r from-[#0F4C81] to-[#1a6b9c] rounded-lg p-6 mb-6 text-white">
        <h1 class="text-2xl font-bold">{{ $greeting }}, {{ $user->name }}!</h1>
        @if($company)
        <p class="mt-2 text-blue-100">{{ $company->name }}</p>
        @endif
        @if($employee && $department)
        <p class="text-blue-100 text-sm">{{ $department->name }} Department</p>
        @endif
    </div>

    @if($company)
    <!-- KPIs Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white p-4 rounded-lg shadow border-l-4 border-green-500">
            <div class="text-sm text-gray-500">Total Revenue</div>
            <div class="text-2xl font-bold text-gray-800">
                ${{ number_format(\App\Models\Payment::where('company_id', $company->id)->sum('amount') ?? 0, 2) }}
            </div>
        </div>
        
        <div class="bg-white p-4 rounded-lg shadow border-l-4 border-blue-500">
            <div class="text-sm text-gray-500">Pending Invoices</div>
            <div class="text-2xl font-bold text-gray-800">
                {{ \App\Models\Invoice::where('company_id', $company->id)->whereIn('status', ['sent', 'overdue'])->count() }}
            </div>
        </div>
        
        <div class="bg-white p-4 rounded-lg shadow border-l-4 border-yellow-500">
            <div class="text-sm text-gray-500">Open Leads</div>
            <div class="text-2xl font-bold text-gray-800">
                {{ \App\Models\Lead::where('company_id', $company->id)->whereNotIn('status', ['won', 'lost'])->count() }}
            </div>
        </div>
        
        <div class="bg-white p-4 rounded-lg shadow border-l-4 border-purple-500">
            <div class="text-sm text-gray-500">Total Employees</div>
            <div class="text-2xl font-bold text-gray-800">
                {{ \App\Models\Employee::where('company_id', $company->id)->count() }}
            </div>
        </div>
    </div>

    <!-- Second Row -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white p-4 rounded-lg shadow border-l-4 border-orange-500">
            <div class="text-sm text-gray-500">Sales Orders</div>
            <div class="text-2xl font-bold text-gray-800">
                {{ \App\Models\SalesOrder::where('company_id', $company->id)->count() }}
            </div>
        </div>
        
        <div class="bg-white p-4 rounded-lg shadow border-l-4 border-teal-500">
            <div class="text-sm text-gray-500">Customers</div>
            <div class="text-2xl font-bold text-gray-800">
                {{ \App\Models\Customer::where('company_id', $company->id)->count() }}
            </div>
        </div>
        
        <div class="bg-white p-4 rounded-lg shadow border-l-4 border-red-500">
            <div class="text-sm text-gray-500">Vendors</div>
            <div class="text-2xl font-bold text-gray-800">
                {{ \App\Models\Vendor::where('company_id', $company->id)->count() }}
            </div>
        </div>
        
        <div class="bg-white p-4 rounded-lg shadow border-l-4 border-indigo-500">
            <div class="text-sm text-gray-500">Products</div>
            <div class="text-2xl font-bold text-gray-800">
                {{ \App\Models\Product::where('company_id', $company->id)->count() }}
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-lg shadow p-4">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Recent Invoices</h3>
            @php($invoices = \App\Models\Invoice::where('company_id', $company->id)->latest()->limit(5)->get())
            @if($invoices->count())
            <ul class="space-y-2">
                @foreach($invoices as $invoice)
                <li class="flex justify-between text-sm">
                    <span>{{ $invoice->invoice_number }}</span>
                    <span class="{{ $invoice->status === 'paid' ? 'text-green-600' : 'text-yellow-600' }}">{{ $invoice->status }}</span>
                    <span>${{ number_format($invoice->total, 2) }}</span>
                </li>
                @endforeach
            </ul>
            @else
            <p class="text-gray-500 text-sm">No invoices yet</p>
            @endif
        </div>
        
        <div class="bg-white rounded-lg shadow p-4">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Recent Leads</h3>
            @php($leads = \App\Models\Lead::where('company_id', $company->id)->latest()->limit(5)->get())
            @if($leads->count())
            <ul class="space-y-2">
                @foreach($leads as $lead)
                <li class="flex justify-between text-sm">
                    <span>{{ $lead->name }}</span>
                    <span class="text-gray-500">{{ $lead->status }}</span>
                </li>
                @endforeach
            </ul>
            @else
            <p class="text-gray-500 text-sm">No leads yet</p>
            @endif
        </div>
    </div>
    @else
    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded">
        <p>No company found. Session company_id: {{ $companyId ?? 'none' }}</p>
    </div>
    @endif
</div>
@endsection