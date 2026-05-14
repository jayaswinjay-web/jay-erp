<div>
    <x-app-page-header>Leave Management</x-app-page-header>

    @if($successMessage)
        <div class="mb-4 px-4 py-3 bg-emerald-50 border border-emerald-200 rounded-lg flex items-center gap-2">
            <svg class="w-5 h-5 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" strip="true" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <p class="text-sm text-emerald-700">{{ $successMessage }}</p>
            <button wire:click="$set('successMessage', '')" class="ml-auto text-emerald-400 hover:text-emerald-600 flex-shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
    @endif

    @if($errorMessage)
        <div class="mb-4 px-4 py-3 bg-red-50 border border-red-200 rounded-lg flex items-center gap-2">
            <svg class="w-5 h-5 text-red-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <p class="text-sm text-red-700">{{ $errorMessage }}</p>
            <button wire:click="$set('errorMessage', '')" class="ml-auto text-red-400 hover:text-red-600 flex-shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
    @endif

    @if(count($balances) > 0)
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 mb-5">
            @foreach($balances as $balance)
                <div class="card p-4">
                    <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">{{ $balance['leave_type']['name'] ?? 'Leave' }}</p>
                    <div class="mt-2 flex items-baseline gap-1">
                        <span class="text-2xl font-bold text-slate-900">{{ $balance['available'] ?? 0 }}</span>
                        <span class="text-xs text-slate-500">/ {{ ($balance['opening_balance'] ?? 0) + ($balance['accrued'] ?? 0) }}</span>
                    </div>
                    <p class="text-xs text-slate-400 mt-1">{{ $balance['taken'] ?? 0 }} taken</p>
                </div>
            @endforeach
        </div>
    @endif

    @if($isApprover)
    <div class="flex gap-1 mb-4 border-b border-slate-200">
        <button wire:click="$set('activeTab', 'my-leaves')"
            class="px-4 py-2 text-sm font-medium border-b-2 transition-colors
            {{ $activeTab === 'my-leaves' ? 'border-indigo-600 text-indigo-600' : 'border-transparent text-slate-500 hover:text-slate-700' }}">
            My Leaves
        </button>
        <button wire:click="$set('activeTab', 'approvals')"
            class="px-4 py-2 text-sm font-medium border-b-2 transition-colors relative
            {{ $activeTab === 'approvals' ? 'border-indigo-600 text-indigo-600' : 'border-transparent text-slate-500 hover:text-slate-700' }}">
            Pending Approvals
            @if(count($pendingApprovals) > 0)
                <span class="ml-1.5 inline-flex items-center justify-center px-1.5 py-0.5 text-xs font-bold rounded-full bg-amber-100 text-amber-700">{{ count($pendingApprovals) }}</span>
            @endif
        </button>
    </div>
    @endif

    @if($activeTab === 'my-leaves')
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-base font-semibold text-slate-900">My Leave Requests</h3>
            <button wire:click="toggleForm" class="btn-primary whitespace-nowrap">
                <svg class="w-4 h-4 mr-1.5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Apply for Leave
            </button>
        </div>

        @if($showForm)
            <div class="card p-5 mb-5">
                <h4 class="text-sm font-semibold text-slate-900 mb-4">New Leave Application</h4>
                <form wire:submit="apply">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Leave Type *</label>
                            <select wire:model="leave_type_id" class="select-field w-full @error('leave_type_id') border-red-500 @enderror">
                                <option value="">Select leave type</option>
                                @foreach($leaveTypes as $type)
                                    <option value="{{ $type['id'] }}">{{ $type['name'] }}</option>
                                @endforeach
                            </select>
                            @error('leave_type_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Total Days</label>
                            <input type="text" value="{{ $total_days }}" class="input-field w-full bg-slate-50" readonly>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Start Date *</label>
                            <input type="date" wire:model.live="start_date" class="input-field w-full @error('start_date') border-red-500 @enderror">
                            @error('start_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">End Date *</label>
                            <input type="date" wire:model.live="end_date" class="input-field w-full @error('end_date') border-red-500 @enderror">
                            @error('end_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Reason</label>
                            <textarea wire:model="reason" rows="3" class="input-field w-full @error('reason') border-red-500 @enderror" placeholder="Optional reason for leave..."></textarea>
                            @error('reason') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div class="flex justify-end gap-3 mt-4 pt-4 border-t border-slate-200">
                        <button type="button" wire:click="toggleForm" class="px-4 py-2 border border-slate-200 rounded-lg text-sm text-slate-700 hover:bg-slate-50 transition-colors">Cancel</button>
                        <button type="submit" class="btn-primary">Submit Application</button>
                    </div>
                </form>
            </div>
        @endif

        <div class="card shadow-sm overflow-hidden">
            <table class="w-full">
                <thead>
                    <tr class="table-header">
                        <th class="text-left px-3 py-2">Date Range</th>
                        <th class="text-left px-3 py-2">Type</th>
                        <th class="text-left px-3 py-2">Days</th>
                        <th class="text-left px-3 py-2">Reason</th>
                        <th class="text-left px-3 py-2">Status</th>
                        <th class="text-center px-3 py-2">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($leaves as $leave)
                        <tr class="table-row">
                            <td class="px-3 py-2 text-sm text-slate-900 font-medium">
                                {{ \Carbon\Carbon::parse($leave['start_date'])->format('M d, Y') }} - {{ \Carbon\Carbon::parse($leave['end_date'])->format('M d, Y') }}
                            </td>
                            <td class="px-3 py-2 text-sm text-slate-600">{{ $leave['leave_type']['name'] ?? 'N/A' }}</td>
                            <td class="px-3 py-2 text-sm text-slate-600">{{ $leave['total_days'] }}</td>
                            <td class="px-3 py-2 text-sm text-slate-600 max-w-xs truncate">{{ $leave['reason'] ?: '-' }}</td>
                            <td class="px-3 py-2"><x-app-badge :status="$leave['status']" /></td>
                            <td class="px-3 py-2 text-center">
                                @if($leave['status'] === 'pending')
                                    <button wire:click="cancelLeave('{{ $leave['id'] }}')" class="text-red-600 hover:text-red-800 text-sm font-medium">Cancel</button>
                                @else
                                    <span class="text-xs text-slate-400">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-3 py-8 text-center text-slate-500">
                                <div class="flex flex-col items-center gap-2">
                                    <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    <p class="text-sm">No leave applications found. Click "Apply for Leave" to submit one.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endif

    @if($activeTab === 'approvals' && $isApprover)
        <div class="card shadow-sm overflow-hidden">
            <div class="px-4 py-3 border-b border-slate-200 bg-slate-50">
                <h3 class="text-sm font-semibold text-slate-900">Pending Leave Approvals</h3>
            </div>
            <table class="w-full">
                <thead>
                    <tr class="table-header">
                        <th class="text-left px-3 py-2">Employee</th>
                        <th class="text-left px-3 py-2">Date Range</th>
                        <th class="text-left px-3 py-2">Type</th>
                        <th class="text-left px-3 py-2">Days</th>
                        <th class="text-left px-3 py-2">Reason</th>
                        <th class="text-center px-3 py-2">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pendingApprovals as $leave)
                        <tr class="table-row">
                            <td class="px-3 py-2">
                                <div class="text-sm font-medium text-slate-900">{{ $leave['employee']['user']['name'] ?? 'Unknown' }}</div>
                                <div class="text-xs text-slate-400">{{ $leave['employee']['designation'] ?? '' }}</div>
                            </td>
                            <td class="px-3 py-2 text-sm text-slate-900 font-medium">
                                {{ \Carbon\Carbon::parse($leave['start_date'])->format('M d') }} - {{ \Carbon\Carbon::parse($leave['end_date'])->format('M d, Y') }}
                            </td>
                            <td class="px-3 py-2 text-sm text-slate-600">{{ $leave['leave_type']['name'] ?? 'N/A' }}</td>
                            <td class="px-3 py-2 text-sm text-slate-600">{{ $leave['total_days'] }}</td>
                            <td class="px-3 py-2 text-sm text-slate-600 max-w-xs truncate">{{ $leave['reason'] ?: '-' }}</td>
                            <td class="px-3 py-2 text-center">
                                @if($rejectingId === $leave['id'])
                                    <div class="flex flex-col items-center gap-2">
                                        <input type="text" wire:model="rejectReason" placeholder="Rejection reason..." class="input-field text-xs w-40">
                                        <div class="flex gap-1">
                                            <button wire:click="rejectLeave" class="text-xs px-2 py-1 bg-red-600 text-white rounded">Confirm</button>
                                            <button wire:click="cancelReject" class="text-xs px-2 py-1 border rounded">Cancel</button>
                                        </div>
                                    </div>
                                @else
                                    <div class="flex items-center justify-center gap-2">
                                        <button wire:click="approveLeave('{{ $leave['id'] }}')"
                                            class="inline-flex items-center px-3 py-1.5 bg-emerald-600 text-white text-xs font-medium rounded-md hover:bg-emerald-700 transition-colors">
                                            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                            Approve
                                        </button>
                                        <button wire:click="confirmReject('{{ $leave['id'] }}')"
                                            class="inline-flex items-center px-3 py-1.5 bg-red-600 text-white text-xs font-medium rounded-md hover:bg-red-700 transition-colors">
                                            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                            Reject
                                        </button>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-3 py-8 text-center text-slate-500">
                                <div class="flex flex-col items-center gap-2">
                                    <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    <p class="text-sm">No pending leave approvals.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endif
</div>
