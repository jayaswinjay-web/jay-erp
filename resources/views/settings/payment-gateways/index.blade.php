@extends('layouts.app')

@section('title', 'Payment Gateways')

@section('content')
<div>
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-5">
        <h1 class="text-2xl font-bold text-slate-900">Payment Gateways</h1>
        <a href="{{ route('payment-gateways.create') }}" class="btn-primary whitespace-nowrap">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Add Gateway
        </a>
    </div>

    <div class="card shadow-sm overflow-hidden">
        <table class="w-full">
            <thead>
                <tr class="table-header">
                    <th class="text-left px-3 py-2">Name</th>
                    <th class="text-left px-3 py-2">Provider</th>
                    <th class="text-left px-3 py-2">VPA</th>
                    <th class="text-left px-3 py-2">Status</th>
                    <th class="text-center px-3 py-2">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($gateways as $gateway)
                <tr class="table-row">
                    <td class="px-3 py-2 text-sm font-medium text-slate-900">{{ $gateway->name }}</td>
                    <td class="px-3 py-2 text-sm text-slate-600">{{ ucfirst($gateway->provider) }}</td>
                    <td class="px-3 py-2 text-sm text-slate-500 font-mono">{{ $gateway->configuration['vpa'] ?? '-' }}</td>
                    <td class="px-3 py-2">
                        <span class="badge badge-{{ $gateway->is_active ? 'success' : 'neutral' }}">
                            {{ $gateway->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td class="px-3 py-2 text-center">
                        <div class="flex items-center justify-center gap-2">
                             <a href="{{ route('payment-gateways.edit', $gateway) }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">Edit</a>
                             <form method="POST" action="{{ route('settings.payment-gateways.toggle-active', $gateway) }}" class="inline">
                                @csrf
                                <button type="submit" class="text-{{ $gateway->is_active ? 'amber' : 'green' }}-600 hover:text-{{ $gateway->is_active ? 'amber' : 'green' }}-800 text-sm font-medium">
                                    {{ $gateway->is_active ? 'Deactivate' : 'Activate' }}
                                </button>
                            </form>
                            <form method="POST" action="{{ route('payment-gateways.destroy', $gateway) }}" class="inline" onsubmit="return confirm('Delete this gateway?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 text-sm font-medium">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-3 py-8 text-center text-slate-500">
                        <div class="flex flex-col items-center gap-2">
                            <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                            <p class="text-sm">No payment gateways configured. Click "Add Gateway" to add one.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-3 py-2 border-t border-slate-200">{{ $gateways->links() }}</div>
    </div>
</div>
@endsection
