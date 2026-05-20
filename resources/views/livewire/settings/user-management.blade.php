<div>
    @if($showForm)
    <div class="card shadow-sm p-6 mb-5">
        <div class="flex items-center justify-between mb-5">
            <h3 class="text-lg font-bold text-slate-900">{{ $editingId ? 'Edit User' : 'Add New User' }}</h3>
            <button wire:click="resetForm" class="text-slate-400 hover:text-slate-600 p-1 rounded-lg hover:bg-slate-100">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        
        @if($error)
        <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-3 py-2 rounded-lg text-sm">{{ $error }}</div>
        @endif

        <div class="space-y-4">
            <div class="grid grid-cols-2 gap-4">
                <div><label class="block text-sm font-medium text-slate-700 mb-1.5">Name *</label><input type="text" wire:model="name" class="input-field @error('name') border-red-500 @enderror">@error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror</div>
                <div><label class="block text-sm font-medium text-slate-700 mb-1.5">Email *</label><input type="email" wire:model="email" class="input-field @error('email') border-red-500 @enderror" @if($editingId) disabled @endif>@error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror</div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div><label class="block text-sm font-medium text-slate-700 mb-1.5">Password</label><input type="password" wire:model="password" class="input-field" placeholder="{{ $editingId ? 'Leave blank to keep current' : '' }}"></div>
                <div><label class="block text-sm font-medium text-slate-700 mb-1.5">Role *</label><select wire:model="roleId" class="select-field w-full"><option value="">Select Role</option>@foreach($roles as $role)<option value="{{ $role['id'] }}">{{ $role['name'] }}</option>@endforeach</select></div>
            </div>
            <div><label class="block text-sm font-medium text-slate-700 mb-1.5">Status</label><select wire:model="status" class="select-field w-full max-w-xs"><option value="active">Active</option><option value="inactive">Inactive</option></select></div>
        </div>

        <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-slate-200">
            <button wire:click="resetForm" class="px-4 py-2 border border-slate-200 rounded-lg text-sm text-slate-700 hover:bg-slate-50 transition-colors">Cancel</button>
            <button wire:click="saveUser" class="btn-primary">{{ $editingId ? 'Update' : 'Create' }} User</button>
        </div>
    </div>
    @endif

    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-5">
        <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search users..." class="input-field w-full sm:w-72">
        <button wire:click="toggleForm" class="btn-primary whitespace-nowrap">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Add User
        </button>
    </div>

    <div class="card shadow-sm overflow-hidden">
        <table class="w-full">
            <thead><tr class="table-header"><th class="text-left px-3 py-2">User</th><th class="text-left px-3 py-2">Role</th><th class="text-left px-3 py-2">Status</th><th class="text-left px-3 py-2">Last Active</th><th class="text-center px-3 py-2">Actions</th></tr></thead>
            <tbody>
                @forelse($users as $user)
                <tr class="table-row">
                    <td class="px-3 py-2"><div class="text-sm font-medium text-slate-900">{{ $user->name }}</div><div class="text-xs text-slate-500">{{ $user->email }}</div></td>
                    <td class="px-3 py-2"><span class="badge badge-primary">{{ $user->roles->first()?->name ?? 'No Role' }}</span></td>
                    <td class="px-3 py-2"><span class="badge badge-{{ $user->status === 'active' ? 'success' : 'danger' }}">{{ ucfirst($user->status) }}</span></td>
                    <td class="px-3 py-2 text-sm text-slate-500">{{ $user->last_active_at ? $user->last_active_at->diffForHumans() : 'Never' }}</td>
                    <td class="px-3 py-2 text-center"><div class="flex items-center justify-center gap-2"><button wire:click="editUser({{ $user->id }})" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">Edit</button><button wire:click="toggleStatus({{ $user->id }})" class="text-slate-600 hover:text-slate-800 text-sm font-medium">{{ $user->status === 'active' ? 'Deactivate' : 'Activate' }}</button><button wire:click="deleteUser({{ $user->id }})" class="text-red-600 hover:text-red-800 text-sm font-medium" onclick="return confirm('Delete this user?')">Delete</button></div></td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-3 py-8 text-center text-slate-500">
                    <div class="flex flex-col items-center gap-2">
                        <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        <p class="text-sm">No users found. Click "Add User" to create one.</p>
                    </div>
                </td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-3 py-2 border-t border-slate-200">{{ $users->links() }}</div>
    </div>
</div>
