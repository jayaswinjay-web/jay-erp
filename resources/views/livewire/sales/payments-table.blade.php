<div>
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-5">
        <div class="flex-1 w-full sm:w-auto flex gap-2">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search payments..." class="input-field w-full sm:w-72">
            <select wire:model.live="statusFilter" class="select-field">
                <option value="">All Methods</option>
                <option value="cash">Cash</option>
                <option value="bank">Bank</option>
                <option value="card">Card</option>
                <option value="online">Online</option>
                <option value="other">Other</option>
            </select>
        </div>
        <button wire:click="openCreate" class="btn-primary whitespace-nowrap">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Add Payment
        </button>
    </div>
    @if($error)
    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-4">{{ $error }}</div>
    @endif
    <div class="card shadow-sm overflow-hidden">
        <table class="w-full">
            <thead><tr class="table-header"><th class="text-left px-3 py-2">Payment #</th><th class="text-left px-3 py-2">Customer</th><th class="text-left px-3 py-2">Amount</th><th class="text-left px-3 py-2">Method</th><th class="text-left px-3 py-2">Date</th><th class="text-center px-3 py-2">Actions</th></tr></thead>
            <tbody>
                @forelse($payments as $payment)
                <tr class="table-row">
                    <td class="px-3 py-2 text-sm font-medium text-indigo-600">{{ $payment->payment_number }}</td>
                    <td class="px-3 py-2 text-sm text-slate-600">{{ $payment->customer?->company_name ?? $payment->customer?->name ?? '-' }}</td>
                    <td class="px-3 py-2 text-sm font-medium text-slate-900">${{ number_format($payment->amount, 2) }}</td>
                    <td class="px-3 py-2 text-sm text-slate-600">{{ ucfirst($payment->payment_method) }}</td>
                    <td class="px-3 py-2 text-sm text-slate-500">{{ $payment->payment_date?->format('M d, Y') ?? '-' }}</td>
                    <td class="px-3 py-2 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <button wire:click="openEdit('{{ $payment->id }}')" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">Edit</button>
                            <button wire:click="confirmDelete('{{ $payment->id }}')" class="text-red-600 hover:text-red-800 text-sm font-medium">Delete</button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-3 py-8 text-center text-slate-500">
                    <div class="flex flex-col items-center gap-2">
                        <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        <p class="text-sm">No payments found. Click "Add Payment" to create one.</p>
                    </div>
                </td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-3 py-2 border-t border-slate-200">{{ $payments->links() }}</div>
    </div>
    @if($showForm)
    <div class="fixed inset-0 z-50 overflow-y-auto" wire:keydown.escape="resetForm">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="fixed inset-0 bg-black/50 backdrop-blur-sm" wire:click="resetForm"></div>
            <div class="relative bg-white rounded-xl shadow-2xl max-w-2xl w-full p-6 max-h-screen overflow-y-auto">
                <div class="flex items-center justify-between mb-5">
                    <h3 class="text-lg font-bold text-slate-900">{{ $editId ? 'Edit Payment' : 'Add New Payment' }}</h3>
                    <button type="button" wire:click="resetForm" class="text-slate-400 hover:text-slate-600 p-1 rounded-lg hover:bg-slate-100">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
                <form wire:submit="save">
                    <div class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div><label class="block text-sm font-medium text-slate-700 mb-1.5">Invoice</label><select wire:model="invoiceId" class="select-field w-full"><option value="">Select invoice</option>@foreach($invoices as $inv)<option value="{{ $inv->id }}">{{ $inv->invoice_number }}</option>@endforeach</select></div>
                            <div><label class="block text-sm font-medium text-slate-700 mb-1.5">Customer</label><select wire:model="customerId" class="select-field w-full"><option value="">Select customer</option>@foreach($customers as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select></div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div><label class="block text-sm font-medium text-slate-700 mb-1.5">Amount *</label><input type="number" wire:model="amount" step="0.01" class="input-field w-full @error('amount') border-red-500 @enderror">@error('amount') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror</div>
                            <div><label class="block text-sm font-medium text-slate-700 mb-1.5">Payment Method *</label><select wire:model="paymentMethod" class="select-field w-full @error('paymentMethod') border-red-500 @enderror"><option value="">Select method</option><option value="cash">Cash</option><option value="bank">Bank</option><option value="card">Card</option><option value="online">Online</option><option value="other">Other</option></select>@error('paymentMethod') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror</div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div><label class="block text-sm font-medium text-slate-700 mb-1.5">Date *</label><input type="date" wire:model="paymentDate" class="input-field w-full @error('paymentDate') border-red-500 @enderror">@error('paymentDate') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror</div>
                            <div><label class="block text-sm font-medium text-slate-700 mb-1.5">Reference</label><input type="text" wire:model="referenceNumber" class="input-field w-full"></div>
                        </div>
                        <div><label class="block text-sm font-medium text-slate-700 mb-1.5">Notes</label><textarea wire:model="notes" rows="2" class="input-field w-full"></textarea></div>
                    </div>
                    <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-slate-200">
                        <button type="button" wire:click="resetForm" class="px-4 py-2 border border-slate-200 rounded-lg text-sm text-slate-700 hover:bg-slate-50 transition-colors">Cancel</button>
                        <button type="submit" class="btn-primary">{{ $editId ? 'Update' : 'Create' }} Payment</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
    @if($showDeleteConfirm)
    <div class="fixed inset-0 z-50 flex items-center justify-center">
        <div class="fixed inset-0 bg-black/50 backdrop-blur-sm" wire:click="$set('showDeleteConfirm', false)"></div>
        <div class="relative bg-white rounded-xl shadow-2xl max-w-md w-full p-6">
            <h3 class="text-lg font-bold text-slate-900 mb-2">Delete Payment?</h3>
            <p class="text-slate-600 mb-6">This action cannot be undone.</p>
            <div class="flex justify-end gap-3">
                <button wire:click="$set('showDeleteConfirm', false)" class="px-4 py-2 border border-slate-200 rounded-lg text-sm text-slate-700 hover:bg-slate-50">Cancel</button>
                <button wire:click="delete" class="px-4 py-2 bg-red-600 text-white rounded-lg text-sm hover:bg-red-700">Delete</button>
            </div>
        </div>
    </div>
    @endif
</div>
