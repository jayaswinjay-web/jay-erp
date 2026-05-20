<div>
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-5">
        <div class="flex-1 w-full sm:w-auto flex gap-2">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search salary components..." class="input-field w-full sm:w-72">
            <select wire:model.live="typeFilter" class="select-field">
                <option value="">All Types</option>
                <option value="earning">Earning</option>
                <option value="deduction">Deduction</option>
            </select>
        </div>
        <button wire:click="openCreate" class="btn-primary whitespace-nowrap">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Add Component
        </button>
    </div>
    <div class="card shadow-sm overflow-hidden">
        <table class="w-full">
            <thead><tr class="table-header"><th class="text-left px-3 py-2">Name</th><th class="text-left px-3 py-2">Type</th><th class="text-left px-3 py-2">Calculation</th><th class="text-left px-3 py-2">Value</th><th class="text-left px-3 py-2">Applies To</th><th class="text-center px-3 py-2">Actions</th></tr></thead>
            <tbody>
                @forelse($components as $component)
                <tr class="table-row">
                    <td class="px-3 py-2 text-sm font-medium text-slate-900">{{ $component->name }}</td>
                    <td class="px-3 py-2">
                        <span class="badge badge-{{ $component->type === 'earning' ? 'success' : 'danger' }}">{{ ucfirst($component->type) }}</span>
                    </td>
                    <td class="px-3 py-2 text-sm text-slate-600">{{ ucfirst($component->calculation_type) }}</td>
                    <td class="px-3 py-2 text-sm text-slate-600">{{ $component->calculation_type === 'percentage' ? $component->value . '%' : number_format($component->value, 2) }}</td>
                    <td class="px-3 py-2 text-sm text-slate-500">{{ ucfirst($component->applies_to) }}</td>
                    <td class="px-3 py-2 text-center"><div class="flex items-center justify-center gap-2"><button wire:click="openEdit('{{ $component->id }}')" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">Edit</button><button wire:click="confirmDelete('{{ $component->id }}')" class="text-red-600 hover:text-red-800 text-sm font-medium">Delete</button></div></td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-3 py-8 text-center text-slate-500">
                    <div class="flex flex-col items-center gap-2">
                        <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                        <p class="text-sm">No salary components found. Click "Add Component" to create one.</p>
                    </div>
                </td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-3 py-2 border-t border-slate-200">{{ $components->links() }}</div>
    </div>
    @if($showForm)
    <div class="fixed inset-0 z-50 overflow-y-auto" wire:keydown.escape="resetForm">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="fixed inset-0 bg-black/50 backdrop-blur-sm" wire:click="resetForm"></div>
            <div class="relative bg-white rounded-xl shadow-2xl max-w-lg w-full p-6 max-h-screen overflow-y-auto">
                <div class="flex items-center justify-between mb-5">
                    <h3 class="text-lg font-bold text-slate-900">{{ $editId ? 'Edit Salary Component' : 'Add New Salary Component' }}</h3>
                    <button type="button" wire:click="resetForm" class="text-slate-400 hover:text-slate-600 p-1 rounded-lg hover:bg-slate-100">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
                <form wire:submit="save">
                    <div class="space-y-4">
                        <div><label class="block text-sm font-medium text-slate-700 mb-1.5">Component Name *</label><input type="text" wire:model="name" class="input-field @error('name') border-red-500 @enderror">@error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror</div>
                        <div class="grid grid-cols-2 gap-4">
                            <div><label class="block text-sm font-medium text-slate-700 mb-1.5">Type *</label><select wire:model="type" class="select-field w-full @error('type') border-red-500 @enderror"><option value="earning">Earning</option><option value="deduction">Deduction</option></select>@error('type') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror</div>
                            <div><label class="block text-sm font-medium text-slate-700 mb-1.5">Calculation *</label><select wire:model="calculationType" class="select-field w-full @error('calculationType') border-red-500 @enderror"><option value="fixed">Fixed Amount</option><option value="percentage">Percentage</option></select>@error('calculationType') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror</div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div><label class="block text-sm font-medium text-slate-700 mb-1.5">Value *</label><input type="number" wire:model="value" step="0.01" class="input-field @error('value') border-red-500 @enderror">@error('value') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror</div>
                            <div><label class="block text-sm font-medium text-slate-700 mb-1.5">Applies To *</label><select wire:model="appliesTo" class="select-field w-full @error('appliesTo') border-red-500 @enderror"><option value="all">All Employees</option><option value="full_time">Full Time</option><option value="part_time">Part Time</option><option value="contract">Contract</option></select>@error('appliesTo') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror</div>
                        </div>
                    </div>
                    <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-slate-200">
                        <button type="button" wire:click="resetForm" class="px-4 py-2 border border-slate-200 rounded-lg text-sm text-slate-700 hover:bg-slate-50 transition-colors">Cancel</button>
                        <button type="submit" class="btn-primary">{{ $editId ? 'Update' : 'Create' }} Component</button>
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
                        <h3 class="text-lg font-bold text-slate-900">Delete Salary Component</h3>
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
