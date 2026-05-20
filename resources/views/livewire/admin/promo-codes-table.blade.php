<div>
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
        <div class="flex-1 w-full sm:w-auto flex gap-2">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search promo codes..." class="px-3 py-2 border border-gray-300 rounded-lg text-sm w-full sm:w-64 focus:outline-none focus:ring-2 focus:ring-[#0F4C81]">
            <select wire:model.live="statusFilter" class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0F4C81]">
                <option value="all">All Status</option>
                <option value="active">Active</option>
                <option value="used">Used</option>
                <option value="expired">Expired</option>
                <option value="suspended">Suspended</option>
            </select>
        </div>
        <button wire:click="openCreate" class="bg-[#0F4C81] hover:bg-[#1E293B] text-white px-4 py-2 rounded-lg text-sm font-medium">+ Create Promo Code</button>
    </div>

    <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-600 uppercase">Code</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-600 uppercase">Type</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-600 uppercase">Company</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-600 uppercase">Uses</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-600 uppercase">Expires</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-600 uppercase">Status</th>
                    <th class="text-center px-4 py-3 text-xs font-semibold text-gray-600 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($promoCodes as $promo)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 text-sm font-mono font-medium text-gray-900">{{ $promo->code }}</td>
                    <td class="px-4 py-3 text-sm text-gray-600">{{ ucfirst($promo->type) }}</td>
                    <td class="px-4 py-3 text-sm text-gray-600">{{ $promo->company_name ?? '-' }}</td>
                    <td class="px-4 py-3 text-sm text-gray-600">{{ $promo->uses_count }}/{{ $promo->max_uses }}</td>
                    <td class="px-4 py-3 text-sm text-gray-600">{{ $promo->expires_at?->format('M d, Y') ?? 'Never' }}</td>
                    <td class="px-4 py-3">
                        @if($promo->status === 'active')
                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">Active</span>
                        @elseif($promo->status === 'used')
                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">Used</span>
                        @elseif($promo->status === 'expired')
                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">Expired</span>
                        @else
                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">Suspended</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-center">
                        <div class="flex items-center justify-center gap-3">
                            <button wire:click="openEdit('{{ $promo->id }}')" class="text-[#0F4C81] hover:text-[#1E293B] text-sm font-medium">Edit</button>
                            <button wire:click="confirmDelete('{{ $promo->id }}')" class="text-red-600 hover:text-red-800 text-sm font-medium">Delete</button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-4 py-8 text-center text-gray-500">No promo codes found. Click "Create Promo Code" to add one.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-4 py-3 border-t border-gray-200">{{ $promoCodes->links() }}</div>
    </div>

    @if($showForm)
    <div class="fixed inset-0 z-50 overflow-y-auto" wire:keydown.escape="resetForm">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="fixed inset-0 bg-black bg-opacity-50" wire:click="resetForm"></div>
            <div class="relative bg-white rounded-xl max-w-lg w-full p-6 max-h-screen overflow-y-auto">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ $editId ? 'Edit Promo Code' : 'Create New Promo Code' }}</h3>
                <form wire:submit="save" class="space-y-4">
                    @if(!$editId)
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Promo Code *</label>
                        <input type="text" wire:model="code" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0F4C81] uppercase" placeholder="ABCD1234">
                        <p class="text-xs text-gray-500 mt-1">Leave empty to auto-generate</p>
                        @error('code') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    @endif

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                        <input type="text" wire:model="description" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0F4C81]" placeholder="Optional description">
                        @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Type *</label>
                            <select wire:model="type" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0F4C81]">
                                <option value="trial">Trial</option>
                                <option value="professional">Professional</option>
                                <option value="enterprise">Enterprise</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Max Uses *</label>
                            <input type="number" wire:model="max_uses" min="1" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0F4C81]">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Company Name</label>
                        <input type="text" wire:model="company_name" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0F4C81]" placeholder="Company getting this code">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                        <input type="email" wire:model="email" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0F4C81]" placeholder="email@company.com">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Expires At</label>
                        <input type="date" wire:model="expires_at" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0F4C81]">
                    </div>

                    <div class="flex justify-end gap-3 mt-6">
                        <button type="button" wire:click="resetForm" class="px-4 py-2 border border-gray-300 rounded-lg text-sm text-gray-700 hover:bg-gray-50">Cancel</button>
                        <button type="submit" class="px-4 py-2 bg-[#0F4C81] text-white rounded-lg text-sm hover:bg-[#1E293B]">{{ $editId ? 'Update' : 'Create' }} Promo Code</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif

    @if($showDeleteConfirm)
    <div class="fixed inset-0 z-50 overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="fixed inset-0 bg-black bg-opacity-50" wire:click="$set('showDeleteConfirm', false)"></div>
            <div class="relative bg-white rounded-xl max-w-md w-full p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Delete Promo Code</h3>
                <p class="text-sm text-gray-600 mb-6">Are you sure you want to delete this promo code? This action cannot be undone.</p>
                <div class="flex justify-end gap-3">
                    <button wire:click="$set('showDeleteConfirm', false)" class="px-4 py-2 border border-gray-300 rounded-lg text-sm text-gray-700 hover:bg-gray-50">Cancel</button>
                    <button wire:click="delete" class="px-4 py-2 bg-red-600 text-white rounded-lg text-sm hover:bg-red-700">Delete</button>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>