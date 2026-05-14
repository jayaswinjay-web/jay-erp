<div>
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-5">
        <div class="flex-1 w-full sm:w-auto flex gap-2">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search positions..." class="input-field w-full sm:w-72">
            <select wire:model.live="statusFilter" class="select-field">
                <option value="">All Status</option>
                <option value="open">Open</option>
                <option value="closed">Closed</option>
                <option value="draft">Draft</option>
            </select>
        </div>
        <button wire:click="openCreate" class="btn-primary whitespace-nowrap">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Add Position
        </button>
    </div>
    @if($error)
    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-4">{{ $error }}</div>
    @endif
    <div class="card shadow-sm overflow-hidden">
        <table class="w-full">
            <thead><tr class="table-header"><th class="text-left px-3 py-2">Title</th><th class="text-left px-3 py-2">Department</th><th class="text-left px-3 py-2">Status</th><th class="text-left px-3 py-2">Headcount</th><th class="text-center px-3 py-2">Actions</th></tr></thead>
            <tbody>
                @forelse($positions as $position)
                <tr class="table-row">
                    <td class="px-3 py-2 text-sm font-medium text-slate-900">{{ $position->title }}</td>
                    <td class="px-3 py-2 text-sm text-slate-600">{{ $position->department?->name ?? '-' }}</td>
                    <td class="px-3 py-2">
                        <span class="badge-{{ $position->status == 'open' ? 'success' : ($position->status == 'closed' ? 'danger' : 'warning') }}">{{ ucfirst($position->status ?? 'draft') }}</span>
                    </td>
                    <td class="px-3 py-2 text-sm text-slate-600">{{ $position->headcount_filled ?? 0 }} / {{ $position->headcount_required ?? 0 }}</td>
                    <td class="px-3 py-2 text-center"><div class="flex items-center justify-center gap-2"><button wire:click="openEdit('{{ $position->id }}')" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">Edit</button><button wire:click="delete('{{ $position->id }}')" class="text-red-600 hover:text-red-800 text-sm font-medium">Delete</button></div></td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-3 py-8 text-center text-slate-500">
                    <div class="flex flex-col items-center gap-2">
                        <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        <p class="text-sm">No job positions found. Click "Add Position" to create one.</p>
                    </div>
                </td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-3 py-2 border-t border-slate-200">{{ $positions->links() }}</div>
    </div>
    @if($showForm)
    <div class="fixed inset-0 z-50 overflow-y-auto" wire:keydown.escape="resetForm">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="fixed inset-0 bg-black/50 backdrop-blur-sm" wire:click="resetForm"></div>
            <div class="relative bg-white rounded-xl shadow-2xl max-w-2xl w-full p-6 max-h-screen overflow-y-auto">
                <div class="flex items-center justify-between mb-5">
                    <h3 class="text-lg font-bold text-slate-900">{{ $editId ? 'Edit Position' : 'Add New Position' }}</h3>
                    <button type="button" wire:click="resetForm" class="text-slate-400 hover:text-slate-600 p-1 rounded-lg hover:bg-slate-100">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
                <form wire:submit="save">
                    <div class="space-y-4">
                        <div><label class="block text-sm font-medium text-slate-700 mb-1.5">Title *</label><input type="text" wire:model="title" class="input-field w-full @error('title') border-red-500 @enderror">@error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror</div>
                        <div class="grid grid-cols-2 gap-4">
                            <div><label class="block text-sm font-medium text-slate-700 mb-1.5">Department</label><select wire:model="departmentId" class="select-field w-full @error('departmentId') border-red-500 @enderror"><option value="">Select Department</option>@foreach($departments as $dept)<option value="{{ $dept->id }}">{{ $dept->name }}</option>@endforeach</select>@error('departmentId') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror</div>
                            <div><label class="block text-sm font-medium text-slate-700 mb-1.5">Status</label><select wire:model="status" class="select-field w-full"><option value="open">Open</option><option value="closed">Closed</option><option value="draft">Draft</option></select></div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div><label class="block text-sm font-medium text-slate-700 mb-1.5">Headcount Required</label><input type="number" wire:model="headcountRequired" min="1" class="input-field w-full"></div>
                            <div><label class="block text-sm font-medium text-slate-700 mb-1.5">Salary Range</label><div class="flex gap-2"><input type="number" wire:model="salaryMin" placeholder="Min" class="input-field w-full"><input type="number" wire:model="salaryMax" placeholder="Max" class="input-field w-full"></div></div>
                        </div>
                        <div><label class="block text-sm font-medium text-slate-700 mb-1.5">Job Description</label><textarea wire:model="jobDescription" rows="3" class="input-field w-full"></textarea></div>
                        <div><label class="block text-sm font-medium text-slate-700 mb-1.5">Requirements</label><textarea wire:model="requirements" rows="3" class="input-field w-full"></textarea></div>
                        <div class="flex items-center gap-2"><input type="checkbox" wire:model="publishOnCareersPage" id="publishOnCareersPage" class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500"><label for="publishOnCareersPage" class="text-sm text-slate-700">Publish on Careers Page</label></div>
                    </div>
                    <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-slate-200">
                        <button type="button" wire:click="resetForm" class="px-4 py-2 border border-slate-200 rounded-lg text-sm text-slate-700 hover:bg-slate-50 transition-colors">Cancel</button>
                        <button type="submit" class="btn-primary">{{ $editId ? 'Update' : 'Create' }} Position</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
</div>
