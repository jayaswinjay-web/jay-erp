<div>
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-5">
        <div class="flex-1 w-full sm:w-auto flex gap-2">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search folders..." class="input-field w-full sm:w-72">
        </div>
        <button wire:click="openCreate" class="btn-primary whitespace-nowrap">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Add Folder
        </button>
    </div>
    <div class="card shadow-sm overflow-hidden">
        <table class="w-full">
            <thead><tr class="table-header"><th class="text-left px-3 py-2">Folder Name</th><th class="text-left px-3 py-2">Child Folders</th><th class="text-left px-3 py-2">Documents</th><th class="text-center px-3 py-2">Actions</th></tr></thead>
            <tbody>
                @forelse($folders as $folder)
                <tr class="table-row">
                    <td class="px-3 py-2 text-sm font-medium text-slate-900">{{ $folder->name }}</td>
                    <td class="px-3 py-2 text-sm text-slate-600">{{ $folder->children->count() }}</td>
                    <td class="px-3 py-2 text-sm text-slate-600">{{ $folder->documents()->count() }}</td>
                    <td class="px-3 py-2 text-center"><div class="flex items-center justify-center gap-2"><button wire:click="openEdit('{{ $folder->id }}')" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">Edit</button><button wire:click="delete('{{ $folder->id }}')" class="text-red-600 hover:text-red-800 text-sm font-medium">Delete</button></div></td>
                </tr>
                @empty
                <tr><td colspan="4" class="px-3 py-8 text-center text-slate-500">
                    <div class="flex flex-col items-center gap-2">
                        <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"></path></svg>
                        <p class="text-sm">No folders found. Click "Add Folder" to create one.</p>
                    </div>
                </td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-3 py-2 border-t border-slate-200">{{ $folders->links() }}</div>
    </div>
    @if($showForm)
    <div class="fixed inset-0 z-50 overflow-y-auto" wire:keydown.escape="resetForm">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="fixed inset-0 bg-black/50 backdrop-blur-sm" wire:click="resetForm"></div>
            <div class="relative bg-white rounded-xl shadow-2xl max-w-2xl w-full p-6 max-h-screen overflow-y-auto">
                <div class="flex items-center justify-between mb-5">
                    <h3 class="text-lg font-bold text-slate-900">{{ $editId ? 'Edit Folder' : 'Add New Folder' }}</h3>
                    <button type="button" wire:click="resetForm" class="text-slate-400 hover:text-slate-600 p-1 rounded-lg hover:bg-slate-100">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
                @if($error)
                <div class="mb-4 p-3 bg-red-50 border border-red-200 rounded-lg text-sm text-red-700">{{ $error }}</div>
                @endif
                <form wire:submit="save">
                    <div class="space-y-4">
                        <div><label class="block text-sm font-medium text-slate-700 mb-1.5">Folder Name *</label><input type="text" wire:model="name" class="input-field w-full @error('name') border-red-500 @enderror">@error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror</div>
                        <div><label class="block text-sm font-medium text-slate-700 mb-1.5">Parent Folder</label><select wire:model="parentId" class="select-field w-full"><option value="">None (Root Folder)</option>@foreach(App\Models\DocumentFolder::whereNull('parent_id')->where('company_id', session('active_company_id'))->get() as $pf)<option value="{{ $pf->id }}">{{ $pf->name }}</option>@endforeach</select></div>
                    </div>
                    <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-slate-200">
                        <button type="button" wire:click="resetForm" class="px-4 py-2 border border-slate-200 rounded-lg text-sm text-slate-700 hover:bg-slate-50 transition-colors">Cancel</button>
                        <button type="submit" class="btn-primary">{{ $editId ? 'Update' : 'Create' }} Folder</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
</div>
