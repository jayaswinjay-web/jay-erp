<div>
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-5">
        <div class="flex-1 w-full sm:w-auto flex gap-2">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search leads..." class="input-field w-full sm:w-72">
            <select wire:model.live="statusFilter" class="select-field">
                <option value="">All Status</option>
                <option value="new">New</option>
                <option value="contacted">Contacted</option>
                <option value="qualified">Qualified</option>
                <option value="proposal">Proposal</option>
                <option value="won">Won</option>
                <option value="lost">Lost</option>
            </select>
        </div>
        <button wire:click="openCreate" class="btn-primary whitespace-nowrap">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Add Lead
        </button>
    </div>
    <div class="card shadow-sm overflow-hidden">
        <table class="w-full">
            <thead><tr class="table-header"><th class="text-left px-3 py-2">Name</th><th class="text-left px-3 py-2">Email</th><th class="text-left px-3 py-2">Company</th><th class="text-left px-3 py-2">Status</th><th class="text-right px-3 py-2">Value</th><th class="text-center px-3 py-2">Actions</th></tr></thead>
            <tbody>
                @forelse($leads as $lead)
                <tr class="table-row">
                    <td class="px-3 py-2 text-sm font-medium text-slate-900">{{ $lead->name }}</td>
                    <td class="px-3 py-2 text-sm text-slate-600">{{ $lead->email }}</td>
                    <td class="px-3 py-2 text-sm text-slate-600">{{ $lead->company_name ?? '-' }}</td>
                    <td class="px-3 py-2">
                        @php $colors = ['new' => 'info', 'contacted' => 'warning', 'qualified' => 'success', 'proposal' => 'info', 'won' => 'success', 'lost' => 'danger']; $c = $colors[$lead->status] ?? 'neutral'; @endphp
                        <span class="badge badge-{{ $c }}">{{ ucfirst($lead->status) }}</span>
                    </td>
                    <td class="px-3 py-2 text-sm text-right font-medium text-slate-900">{{ number_format($lead->estimated_value ?? 0, 2) }}</td>
                    <td class="px-3 py-2 text-center"><div class="flex items-center justify-center gap-2"><button wire:click="openEdit('{{ $lead->id }}')" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">Edit</button><button wire:click="confirmDelete('{{ $lead->id }}')" class="text-red-600 hover:text-red-800 text-sm font-medium">Delete</button></div></td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-3 py-8 text-center text-slate-500">
                    <div class="flex flex-col items-center gap-2">
                        <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        <p class="text-sm">No leads found. Click "Add Lead" to create one.</p>
                    </div>
                </td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-3 py-2 border-t border-slate-200">{{ $leads->links() }}</div>
    </div>
    @if($showForm)
    <div class="fixed inset-0 z-50 overflow-y-auto" wire:keydown.escape="resetForm">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="fixed inset-0 bg-black/50 backdrop-blur-sm" wire:click="resetForm"></div>
            <div class="relative bg-white rounded-xl shadow-2xl max-w-2xl w-full p-6 max-h-screen overflow-y-auto">
                <div class="flex items-center justify-between mb-5">
                    <h3 class="text-lg font-bold text-slate-900">{{ $editId ? 'Edit Lead' : 'Add New Lead' }}</h3>
                    <button type="button" wire:click="resetForm" class="text-slate-400 hover:text-slate-600 p-1 rounded-lg hover:bg-slate-100">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
                <form wire:submit="save">
                    <div class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div><label class="block text-sm font-medium text-slate-700 mb-1.5">Name *</label><input type="text" wire:model="leadName" class="input-field w-full @error('leadName') border-red-500 @enderror">@error('leadName') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror</div>
                            <div><label class="block text-sm font-medium text-slate-700 mb-1.5">Email *</label><input type="email" wire:model="leadEmail" class="input-field w-full @error('leadEmail') border-red-500 @enderror">@error('leadEmail') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror</div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div><label class="block text-sm font-medium text-slate-700 mb-1.5">Phone</label><input type="text" wire:model="leadPhone" class="input-field w-full"></div>
                            <div><label class="block text-sm font-medium text-slate-700 mb-1.5">Company</label><input type="text" wire:model="leadCompany" class="input-field w-full"></div>
                        </div>
                        <div class="border-t border-slate-200 pt-4">
                            <h4 class="text-sm font-semibold text-slate-900 mb-3">Details & Settings</h4>
                            <div class="grid grid-cols-2 gap-4">
                                <div><label class="block text-sm font-medium text-slate-700 mb-1.5">Status *</label><select wire:model="leadStatus" class="select-field w-full"><option value="new">New</option><option value="contacted">Contacted</option><option value="qualified">Qualified</option><option value="proposal">Proposal</option><option value="won">Won</option><option value="lost">Lost</option></select></div>
                                <div><label class="block text-sm font-medium text-slate-700 mb-1.5">Estimated Value</label><input type="number" wire:model="leadValue" step="0.01" class="input-field w-full"></div>
                            </div>
                        </div>
                        <div><label class="block text-sm font-medium text-slate-700 mb-1.5">Notes</label><textarea wire:model="leadNotes" rows="3" class="input-field w-full"></textarea></div>
                    </div>
                    <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-slate-200">
                        <button type="button" wire:click="resetForm" class="px-4 py-2 border border-slate-200 rounded-lg text-sm text-slate-700 hover:bg-slate-50 transition-colors">Cancel</button>
                        <button type="submit" class="btn-primary">{{ $editId ? 'Update' : 'Create' }} Lead</button>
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
                        <h3 class="text-lg font-bold text-slate-900">Delete Lead</h3>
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
