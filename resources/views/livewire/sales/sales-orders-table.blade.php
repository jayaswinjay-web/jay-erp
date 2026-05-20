<div>
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-5">
        <div class="flex-1 w-full sm:w-auto flex gap-2">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search sales orders..." class="input-field w-full sm:w-72">
            <select wire:model.live="statusFilter" class="select-field">
                <option value="">All Status</option>
                <option value="draft">Draft</option>
                <option value="confirmed">Confirmed</option>
                <option value="in_production">In Production</option>
                <option value="shipped">Shipped</option>
                <option value="delivered">Delivered</option>
                <option value="cancelled">Cancelled</option>
            </select>
        </div>
        <button wire:click="openCreate" class="btn-primary whitespace-nowrap">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Add Sales Order
        </button>
    </div>
    <div class="card shadow-sm overflow-hidden">
        <table class="w-full">
            <thead><tr class="table-header"><th class="text-left px-3 py-2">Order #</th><th class="text-left px-3 py-2">Customer</th><th class="text-left px-3 py-2">Order Date</th><th class="text-left px-3 py-2">Delivery Date</th><th class="text-right px-3 py-2">Total</th><th class="text-left px-3 py-2">Status</th><th class="text-center px-3 py-2">Actions</th></tr></thead>
            <tbody>
                @forelse($orders as $order)
                <tr class="table-row">
                    <td class="px-3 py-2 text-sm font-medium text-indigo-600">{{ $order->order_number }}</td>
                    <td class="px-3 py-2 text-sm text-slate-600">{{ $order->customer->company_name ?? '-' }}</td>
                    <td class="px-3 py-2 text-sm text-slate-600">{{ $order->order_date ? \Carbon\Carbon::parse($order->order_date)->format('M d, Y') : '-' }}</td>
                    <td class="px-3 py-2 text-sm text-slate-600">{{ $order->expected_delivery_date ? \Carbon\Carbon::parse($order->expected_delivery_date)->format('M d, Y') : '-' }}</td>
                    <td class="px-3 py-2 text-sm text-right font-medium text-slate-900">{{ number_format($order->total, 2) }}</td>
                    <td class="px-3 py-2">
                        @php $colors = ['draft' => 'neutral', 'confirmed' => 'info', 'in_production' => 'warning', 'shipped' => 'info', 'delivered' => 'success', 'cancelled' => 'danger']; @endphp
                        <span class="badge badge-{{ $colors[$order->status] ?? 'neutral' }}">{{ ucfirst(str_replace('_', ' ', $order->status)) }}</span>
                    </td>
                    <td class="px-3 py-2 text-center"><div class="flex items-center justify-center gap-2"><button wire:click="openEdit('{{ $order->id }}')" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">Edit</button><button wire:click="confirmDelete('{{ $order->id }}')" class="text-red-600 hover:text-red-800 text-sm font-medium">Delete</button></div></td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-3 py-8 text-center text-slate-500">
                    <div class="flex flex-col items-center gap-2">
                        <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                        <p class="text-sm">No sales orders found. Click "Add Sales Order" to create one.</p>
                    </div>
                </td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-3 py-2 border-t border-slate-200">{{ $orders->links() }}</div>
    </div>
    @if($showForm)
    <div class="fixed inset-0 z-50 overflow-y-auto" wire:keydown.escape="resetForm">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="fixed inset-0 bg-black/50 backdrop-blur-sm" wire:click="resetForm"></div>
            <div class="relative bg-white rounded-xl shadow-2xl max-w-2xl w-full p-6 max-h-screen overflow-y-auto">
                <div class="flex items-center justify-between mb-5">
                    <h3 class="text-lg font-bold text-slate-900">{{ $editId ? 'Edit Sales Order' : 'Add New Sales Order' }}</h3>
                    <button type="button" wire:click="resetForm" class="text-slate-400 hover:text-slate-600 p-1 rounded-lg hover:bg-slate-100">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
                <form wire:submit="save">
                    <div class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div><label class="block text-sm font-medium text-slate-700 mb-1.5">Order Number *</label><input type="text" wire:model="orderNumber" class="input-field w-full @error('orderNumber') border-red-500 @enderror">@error('orderNumber') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror</div>
                            <div><label class="block text-sm font-medium text-slate-700 mb-1.5">Customer *</label><select wire:model="customerId" class="select-field w-full @error('customerId') border-red-500 @enderror"><option value="">Select customer</option>@foreach($customers as $c)<option value="{{ $c->id }}">{{ $c->company_name }}</option>@endforeach</select>@error('customerId') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror</div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div><label class="block text-sm font-medium text-slate-700 mb-1.5">Order Date *</label><input type="date" wire:model="orderDate" class="input-field w-full @error('orderDate') border-red-500 @enderror">@error('orderDate') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror</div>
                            <div><label class="block text-sm font-medium text-slate-700 mb-1.5">Expected Delivery</label><input type="date" wire:model="expectedDeliveryDate" class="input-field w-full"></div>
                        </div>
                        <div class="border-t border-slate-200 pt-4">
                            <h4 class="text-sm font-semibold text-slate-900 mb-3">Amounts</h4>
                            <div class="grid grid-cols-3 gap-4">
                                <div><label class="block text-sm font-medium text-slate-700 mb-1.5">Subtotal *</label><input type="number" wire:model="subtotal" step="0.01" class="input-field w-full @error('subtotal') border-red-500 @enderror">@error('subtotal') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror</div>
                                <div><label class="block text-sm font-medium text-slate-700 mb-1.5">Tax Amount</label><input type="number" wire:model="taxAmount" step="0.01" class="input-field w-full"></div>
                                <div><label class="block text-sm font-medium text-slate-700 mb-1.5">Shipping</label><input type="number" wire:model="shippingAmount" step="0.01" class="input-field w-full"></div>
                            </div>
                            <div class="grid grid-cols-2 gap-4 mt-4">
                                <div><label class="block text-sm font-medium text-slate-700 mb-1.5">Total *</label><input type="number" wire:model="total" step="0.01" class="input-field w-full font-medium bg-slate-50 @error('total') border-red-500 @enderror">@error('total') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror</div>
                                <div><label class="block text-sm font-medium text-slate-700 mb-1.5">Status *</label><select wire:model="status" class="select-field w-full"><option value="draft">Draft</option><option value="confirmed">Confirmed</option><option value="in_production">In Production</option><option value="shipped">Shipped</option><option value="delivered">Delivered</option><option value="cancelled">Cancelled</option></select></div>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div><label class="block text-sm font-medium text-slate-700 mb-1.5">Notes</label><textarea wire:model="notes" rows="2" class="input-field w-full"></textarea></div>
                            <div><label class="block text-sm font-medium text-slate-700 mb-1.5">Terms</label><textarea wire:model="terms" rows="2" class="input-field w-full"></textarea></div>
                        </div>
                    </div>
                    <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-slate-200">
                        <button type="button" wire:click="resetForm" class="px-4 py-2 border border-slate-200 rounded-lg text-sm text-slate-700 hover:bg-slate-50 transition-colors">Cancel</button>
                        <button type="submit" class="btn-primary">{{ $editId ? 'Update' : 'Create' }} Sales Order</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
    @if($showDeleteConfirm)
    <div class="fixed inset-0 z-50 overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="fixed inset-0 bg-black/50 backdrop-blur-sm" wire:click="$set('showDeleteConfirm', false)"></div>
            <div class="relative bg-white rounded-xl shadow-2xl max-w-md w-full p-6">
                <div class="flex items-center gap-3 mb-4">
                    <div class="p-2 rounded-full bg-red-100">
                        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">Delete Sales Order</h3>
                        <p class="text-sm text-slate-500">This action cannot be undone</p>
                    </div>
                </div>
                <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-slate-200">
                    <button wire:click="$set('showDeleteConfirm', false)" class="px-4 py-2 border border-slate-200 rounded-lg text-sm text-slate-700 hover:bg-slate-50 transition-colors">Cancel</button>
                    <button wire:click="delete" class="px-4 py-2 bg-red-600 text-white rounded-lg text-sm hover:bg-red-700 transition-colors">Delete</button>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
