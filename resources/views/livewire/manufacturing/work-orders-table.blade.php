<div>
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
        <div class="flex-1 w-full sm:w-auto flex gap-2">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search work orders..." class="px-3 py-1 border border-gray-300 rounded-md text-sm w-full sm:w-64 focus:outline-none focus:ring-2 focus:ring-[#0F4C81]">
            <select wire:model.live="statusFilter" class="px-3 py-1 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-[#0F4C81]">
                <option value="">All Status</option>
                <option value="draft">Draft</option>
                <option value="in_production">In Production</option>
                <option value="quality_check">Quality Check</option>
                <option value="completed">Completed</option>
                <option value="cancelled">Cancelled</option>
            </select>
        </div>
        <button wire:click="openCreate" class="btn-primary whitespace-nowrap">+ Add Work Order</button>
    </div>
    <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
        <table class="w-full">
            <thead><tr class="table-header"><th class="text-left px-3 py-1.5">WO #</th><th class="text-left px-3 py-1.5">Product</th><th class="text-left px-3 py-1.5">Planned</th><th class="text-left px-3 py-1.5">Produced</th><th class="text-left px-3 py-1.5">Start Date</th><th class="text-left px-3 py-1.5">Status</th><th class="text-center px-3 py-1.5">Actions</th></tr></thead>
            <tbody>
                @forelse($workOrders as $wo)
                <tr class="table-row">
                    <td class="px-3 py-1 text-sm font-medium text-gray-900 font-mono">{{ $wo->work_order_number }}</td>
                    <td class="px-3 py-1 text-sm text-gray-600">{{ $wo->bom?->product?->name ?? '-' }}</td>
                    <td class="px-3 py-1 text-sm text-gray-600">{{ number_format($wo->quantity_planned, 2) }}</td>
                    <td class="px-3 py-1 text-sm text-gray-600">{{ number_format($wo->quantity_produced, 2) }}</td>
                    <td class="px-3 py-1 text-sm text-gray-600">{{ $wo->start_date ? $wo->start_date->format('Y-m-d') : '-' }}</td>
                    <td class="px-3 py-1">
                        @php $sc = ['draft' => 'gray', 'in_production' => 'info', 'quality_check' => 'warning', 'completed' => 'success', 'cancelled' => 'danger']; @endphp
                        <span class="badge badge-{{ $sc[$wo->status] ?? 'gray' }}">{{ str_replace('_', ' ', ucfirst($wo->status)) }}</span>
                    </td>
                    <td class="px-3 py-1 text-center"><div class="flex items-center justify-center gap-2"><button wire:click="openEdit('{{ $wo->id }}')" class="text-[#0F4C81] hover:text-[#1E293B] text-sm font-medium">Edit</button><button wire:click="confirmDelete('{{ $wo->id }}')" class="text-red-600 hover:text-red-800 text-sm font-medium">Delete</button></div></td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-3 py-6 text-center text-gray-500">No work orders found. Click "Add Work Order" to create one.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-3 py-1.5 border-t border-gray-200">{{ $workOrders->links() }}</div>
    </div>
    @if($showForm)
    <div class="fixed inset-0 z-50 overflow-y-auto" wire:keydown.escape="resetForm">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="fixed inset-0 bg-black bg-opacity-50" wire:click="resetForm"></div>
            <div class="relative bg-white rounded-lg max-w-2xl w-full p-6 max-h-screen overflow-y-auto">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ $editId ? 'Edit Work Order' : 'Add New Work Order' }}</h3>
                <form wire:submit="save">
                    <div class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">WO Number *</label><input type="text" wire:model="workOrderNumber" class="w-full px-3 py-1 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-[#0F4C81] @error('workOrderNumber') border-red-500 @enderror">@error('workOrderNumber') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror</div>
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">BOM *</label><select wire:model="bomId" class="w-full px-3 py-1 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-[#0F4C81]"><option value="">-- Select BOM --</option>@foreach($boms as $b)<option value="{{ $b->id }}">{{ $b->name }} (v{{ $b->version }})</option>@endforeach</select></div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">Sales Order</label><select wire:model="salesOrderId" class="w-full px-3 py-1 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-[#0F4C81]"><option value="">-- None --</option>@foreach($salesOrders as $so)<option value="{{ $so->id }}">{{ $so->order_number }}</option>@endforeach</select></div>
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">Status *</label><select wire:model="status" class="w-full px-3 py-1 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-[#0F4C81]"><option value="draft">Draft</option><option value="in_production">In Production</option><option value="quality_check">Quality Check</option><option value="completed">Completed</option><option value="cancelled">Cancelled</option></select></div>
                        </div>
                        <div class="grid grid-cols-3 gap-4">
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">Start Date *</label><input type="date" wire:model="startDate" class="w-full px-3 py-1 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-[#0F4C81] @error('startDate') border-red-500 @enderror">@error('startDate') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror</div>
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">End Date</label><input type="date" wire:model="endDate" class="w-full px-3 py-1 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-[#0F4C81]"></div>
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">Qty Planned *</label><input type="number" wire:model="quantityPlanned" step="0.01" class="w-full px-3 py-1 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-[#0F4C81] @error('quantityPlanned') border-red-500 @enderror">@error('quantityPlanned') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror</div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">Qty Produced</label><input type="number" wire:model="quantityProduced" step="0.01" class="w-full px-3 py-1 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-[#0F4C81]"></div>
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">Qty Rejected</label><input type="number" wire:model="quantityRejected" step="0.01" class="w-full px-3 py-1 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-[#0F4C81]"></div>
                        </div>
                        <div><label class="block text-sm font-medium text-gray-700 mb-1">Notes</label><textarea wire:model="notes" rows="2" class="w-full px-3 py-1 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-[#0F4C81]"></textarea></div>
                    </div>
                    <div class="flex justify-end gap-3 mt-6"><button type="button" wire:click="resetForm" class="px-3 py-1 border border-gray-300 rounded-md text-sm text-gray-700 hover:bg-gray-50">Cancel</button><button type="submit" class="btn-primary">{{ $editId ? 'Update' : 'Create' }} Work Order</button></div>
                </form>
            </div>
        </div>
    </div>
    @endif
    @if($showDeleteConfirm)
    <div class="fixed inset-0 z-50 overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="fixed inset-0 bg-black bg-opacity-50" wire:click="$set('showDeleteConfirm', false)"></div>
            <div class="relative bg-white rounded-lg max-w-md w-full p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Delete Work Order</h3>
                <p class="text-sm text-gray-600 mb-6">Are you sure you want to delete this work order? This action cannot be undone.</p>
                <div class="flex justify-end gap-3"><button wire:click="$set('showDeleteConfirm', false)" class="px-3 py-1 border border-gray-300 rounded-md text-sm text-gray-700 hover:bg-gray-50">Cancel</button><button wire:click="delete" class="px-3 py-1 bg-red-600 text-white rounded-md text-sm hover:bg-red-700">Delete</button></div>
            </div>
        </div>
    </div>
    @endif
</div>
