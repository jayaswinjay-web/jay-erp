@extends('layouts.app')

@section('title', $data['summary']['report_name'] ?? 'Report')

@section('content')
<div class="p-6">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">{{ $data['summary']['report_name'] ?? 'Report' }}</h1>
            <p class="text-sm text-gray-500 mt-1">Generated on {{ now()->format('F d, Y H:i') }}</p>
        </div>
        <div class="flex gap-2">
            <form method="POST" action="{{ route('reports.export-pdf') }}">
                @csrf
                <input type="hidden" name="report_type" value="{{ request('report_type') }}">
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm hover:bg-indigo-700">Export PDF</button>
            </form>
            <form method="POST" action="{{ route('reports.export-excel') }}">
                @csrf
                <input type="hidden" name="report_type" value="{{ request('report_type') }}">
                <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-md text-sm hover:bg-green-700">Export Excel</button>
            </form>
            <a href="{{ route('reports.index') }}" class="px-4 py-2 border border-gray-300 rounded-md text-sm text-gray-700 hover:bg-gray-50">Back to Reports</a>
        </div>
    </div>

    @isset($data['error'])
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">{{ $data['error'] }}</div>
    @else
        @isset($data['summary'])
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
            @foreach($data['summary'] as $key => $value)
                @if(!in_array($key, ['report_name']))
                <div class="bg-white rounded-lg border border-gray-200 p-4">
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">{{ Str::title(str_replace('_', ' ', $key)) }}</p>
                    <p class="text-xl font-bold text-gray-900 mt-1">
                        @if(is_float($value) || is_double($value))
                            ${{ number_format($value, 2) }}
                        @else
                            {{ $value }}
                        @endif
                    </p>
                </div>
                @endif
            @endforeach
        </div>
        @endisset

        @isset($data['invoices'])
        <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
            <h3 class="text-lg font-semibold text-gray-900 px-4 py-3 border-b border-gray-200">Invoices</h3>
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50">
                        <th class="text-left px-4 py-2 text-xs font-medium text-gray-500 uppercase">Invoice #</th>
                        <th class="text-left px-4 py-2 text-xs font-medium text-gray-500 uppercase">Customer</th>
                        <th class="text-left px-4 py-2 text-xs font-medium text-gray-500 uppercase">Date</th>
                        <th class="text-right px-4 py-2 text-xs font-medium text-gray-500 uppercase">Total</th>
                        <th class="text-right px-4 py-2 text-xs font-medium text-gray-500 uppercase">Paid</th>
                        <th class="text-right px-4 py-2 text-xs font-medium text-gray-500 uppercase">Balance</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data['invoices'] as $invoice)
                    <tr class="border-t border-gray-100">
                        <td class="px-4 py-2 text-sm font-medium text-indigo-600">{{ $invoice->invoice_number }}</td>
                        <td class="px-4 py-2 text-sm text-gray-600">{{ $invoice->customer?->company_name ?? '-' }}</td>
                        <td class="px-4 py-2 text-sm text-gray-600">{{ $invoice->invoice_date?->format('M d, Y') ?? '-' }}</td>
                        <td class="px-4 py-2 text-sm text-right font-medium">${{ number_format($invoice->total, 2) }}</td>
                        <td class="px-4 py-2 text-sm text-right">${{ number_format($invoice->paid_amount, 2) }}</td>
                        <td class="px-4 py-2 text-sm text-right">${{ number_format($invoice->balance_due, 2) }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="px-4 py-4 text-center text-sm text-gray-500">No invoices found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @endisset

        @isset($data['bills'])
        <div class="bg-white rounded-lg border border-gray-200 overflow-hidden mt-6">
            <h3 class="text-lg font-semibold text-gray-900 px-4 py-3 border-b border-gray-200">Bills</h3>
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50">
                        <th class="text-left px-4 py-2 text-xs font-medium text-gray-500 uppercase">Bill #</th>
                        <th class="text-left px-4 py-2 text-xs font-medium text-gray-500 uppercase">Vendor</th>
                        <th class="text-left px-4 py-2 text-xs font-medium text-gray-500 uppercase">Date</th>
                        <th class="text-right px-4 py-2 text-xs font-medium text-gray-500 uppercase">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data['bills'] as $bill)
                    <tr class="border-t border-gray-100">
                        <td class="px-4 py-2 text-sm font-medium text-indigo-600">{{ $bill->bill_number }}</td>
                        <td class="px-4 py-2 text-sm text-gray-600">{{ $bill->vendor?->name ?? '-' }}</td>
                        <td class="px-4 py-2 text-sm text-gray-600">{{ $bill->bill_date?->format('M d, Y') ?? '-' }}</td>
                        <td class="px-4 py-2 text-sm text-right font-medium">${{ number_format($bill->total, 2) }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="px-4 py-4 text-center text-sm text-gray-500">No bills found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @endisset

        @isset($data['products'])
        <div class="bg-white rounded-lg border border-gray-200 overflow-hidden mt-6">
            <h3 class="text-lg font-semibold text-gray-900 px-4 py-3 border-b border-gray-200">Products</h3>
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50">
                        <th class="text-left px-4 py-2 text-xs font-medium text-gray-500 uppercase">Product</th>
                        <th class="text-left px-4 py-2 text-xs font-medium text-gray-500 uppercase">SKU</th>
                        <th class="text-right px-4 py-2 text-xs font-medium text-gray-500 uppercase">Stock</th>
                        <th class="text-right px-4 py-2 text-xs font-medium text-gray-500 uppercase">Price</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data['products'] as $product)
                    <tr class="border-t border-gray-100">
                        <td class="px-4 py-2 text-sm font-medium text-gray-900">{{ $product->name }}</td>
                        <td class="px-4 py-2 text-sm text-gray-600">{{ $product->sku ?? '-' }}</td>
                        <td class="px-4 py-2 text-sm text-right">{{ $product->current_stock ?? 0 }}</td>
                        <td class="px-4 py-2 text-sm text-right">${{ number_format($product->unit_price ?? 0, 2) }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="px-4 py-4 text-center text-sm text-gray-500">No products found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @endisset

        @isset($data['projects'])
        <div class="bg-white rounded-lg border border-gray-200 overflow-hidden mt-6">
            <h3 class="text-lg font-semibold text-gray-900 px-4 py-3 border-b border-gray-200">Projects</h3>
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50">
                        <th class="text-left px-4 py-2 text-xs font-medium text-gray-500 uppercase">Project</th>
                        <th class="text-left px-4 py-2 text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="text-right px-4 py-2 text-xs font-medium text-gray-500 uppercase">Budget</th>
                        <th class="text-right px-4 py-2 text-xs font-medium text-gray-500 uppercase">Expenses</th>
                        <th class="text-right px-4 py-2 text-xs font-medium text-gray-500 uppercase">Billed</th>
                        <th class="text-right px-4 py-2 text-xs font-medium text-gray-500 uppercase">Profit</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data['projects'] as $projectData)
                    <tr class="border-t border-gray-100">
                        <td class="px-4 py-2 text-sm font-medium text-gray-900">{{ $projectData['project']->name ?? '-' }}</td>
                        <td class="px-4 py-2"><x-app-badge :status="$projectData['project']->status ?? 'draft'" /></td>
                        <td class="px-4 py-2 text-sm text-right">${{ number_format($projectData['project']->budget ?? 0, 2) }}</td>
                        <td class="px-4 py-2 text-sm text-right">${{ number_format($projectData['total_expenses'] ?? 0, 2) }}</td>
                        <td class="px-4 py-2 text-sm text-right">${{ number_format($projectData['total_billed'] ?? 0, 2) }}</td>
                        <td class="px-4 py-2 text-sm text-right font-medium {{ ($projectData['profitability'] ?? 0) >= 0 ? 'text-green-600' : 'text-red-600' }}">${{ number_format($projectData['profitability'] ?? 0, 2) }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="px-4 py-4 text-center text-sm text-gray-500">No projects found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @endisset
    @endisset
</div>
@endsection
