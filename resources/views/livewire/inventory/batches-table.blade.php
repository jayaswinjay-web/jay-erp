<div>
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-5">
        <div class="flex-1 w-full sm:w-auto flex gap-2">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search batches..." class="input-field w-full sm:w-72">
            <select wire:model.live="productFilter" class="select-field">
                <option value="">All Products</option>
                @foreach(\App\Models\Product::all() as $product)
                <option value="{{ $product->id }}">{{ $product->name }}</option>
                @endforeach
            </select>
        </div>
        <button wire:click="openCreate" class="btn-primary whitespace-nowrap">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Add Batch
        </button>
    </div>
    <div class="card shadow-sm overflow-hidden">
        <table class="w-full">
            <thead><tr class="table-header"><th class="text-left px-3 py-2">Batch Number</th><th class="text-left px-3 py-2">Product</th><th class="text-left px-3 py-2">Quantity</th><th class="text-left px-3 py-2">Manufacture Date</th><th class="text-left px-3 py-2">Expiry Date</th><th class="text-left px-3 py-2">Status</th><th class="text-center px-3 py-2">Actions</th></tr></thead>
            <tbody>
                @forelse($batches as $batch)
                <tr class="table-row">
                    <td class="px-3 py-2 text-sm font-medium text-slate-900">{{ $batch->batch_number }}</td>
                    <td class="px-3 py-2 text-sm text-slate-600">{{ $batch->product?->name ?? '-' }}</td>
                    <td class="px-3 py-2 text-sm text-slate-600">{{ number_format($batch->quantity, 2) }}</td>
                    <td class="px-3 py-2 text-sm text-slate-600">{{ $batch->manufacture_date?->format('Y-m-d') ?? '-' }}</td>
                    <td class="px-3 py-2 text-sm text-slate-600">{{ $batch->expiry_date?->format('Y-m-d') ?? '-' }}</td>
                    <td class="px-3 py-2">
                        @if($batch->expiry_date && $batch->expiry_date->isPast())
                        <span class="badge badge-danger">Expired</span>
                        @elseif($batch->expiry_date && $batch->expiry_date->diffInDays(now()) <= 30)
                        <span class="badge badge-warning">Expiring Soon</span>
                        @else
                        <span class="badge badge-success">Valid</span>
                        @endif
                    </td>
                    <td class="px-3 py-2 text-center"><div class="flex items-center justify-center gap-2"><button wire:click="openEdit('{{ $batch->id }}')" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">Edit</button><button wire:click="delete('{{ $batch->id }}')" class="text-red-600 hover:text-red-800 text-sm font-medium">Delete</button></div></td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-3 py-8 text-center text-slate-500">
                    <div class="flex flex-col items-center gap-2">
                        <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                        <p class="text-sm">No batches found. Click "Add Batch" to create one.</p>
                    </div>
                </td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-3 py-2 border-t border-slate-200">{{ $batches->links() }}</div>
    </div>
    @if($showForm)
    <div class="fixed inset-0 z-50 overflow-y-auto" wire:keydown.escape="resetForm">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="fixed inset-0 bg-black/50 backdrop-blur-sm" wire:click="resetForm"></div>
            <div class="relative bg-white rounded-xl shadow-2xl max-w-2xl w-full p-6 max-h-screen overflow-y-auto">
                <div class="flex items-center justify-between mb-5">
                    <h3 class="text-lg font-bold text-slate-900">{{ $editId ? 'Edit Batch' : 'Add New Batch' }}</h3>
                    <button type="button" wire:click="resetForm" class="text-slate-400 hover:text-slate-600 p-1 rounded-lg hover:bg-slate-100">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
                @if($error)
                <div class="mb-4 p-3 bg-red-50 border border-red-200 rounded-lg text-sm text-red-700">{{ $error }}</div>
                @endif
                <form wire:submit="save">
                    <div class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div><label class="block text-sm font-medium text-slate-700 mb-1.5">Batch Number *</label><input type="text" wire:model="batchNumber" class="input-field @error('batchNumber') border-red-500 @enderror">@error('batchNumber') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror</div>
                            <div><label class="block text-sm font-medium text-slate-700 mb-1.5">Product *</label><select wire:model="productId" class="select-field w-full @error('productId') border-red-500 @enderror"><option value="">Select Product</option>@foreach(\App\Models\Product::all() as $p)<option value="{{ $p->id }}">{{ $p->name }}</option>@endforeach</select>@error('productId') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror</div>
                        </div>
                        <div><label class="block text-sm font-medium text-slate-700 mb-1.5">Quantity *</label><input type="number" wire:model="quantity" step="0.01" class="input-field @error('quantity') border-red-500 @enderror">@error('quantity') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror</div>
                        <div class="grid grid-cols-2 gap-4">
                            <div><label class="block text-sm font-medium text-slate-700 mb-1.5">Manufacture Date</label><input type="date" wire:model="manufactureDate" class="input-field"></div>
                            <div><label class="block text-sm font-medium text-slate-700 mb-1.5">Expiry Date</label><input type="date" wire:model="expiryDate" class="input-field"></div>
                        </div>
                        <div><label class="block text-sm font-medium text-slate-700 mb-1.5">Notes</label><textarea wire:model="notes" rows="2" class="input-field"></textarea></div>
                    </div>
                    <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-slate-200">
                        <button type="button" wire:click="resetForm" class="px-4 py-2 border border-slate-200 rounded-lg text-sm text-slate-700 hover:bg-slate-50 transition-colors">Cancel</button>
                        <button type="submit" class="btn-primary">{{ $editId ? 'Update' : 'Create' }} Batch</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
</div>
