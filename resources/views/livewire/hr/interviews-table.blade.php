<div>
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-5">
        <div class="flex-1 w-full sm:w-auto flex gap-2">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search interviews..." class="input-field w-full sm:w-72">
            <select wire:model.live="statusFilter" class="select-field">
                <option value="">All Status</option>
                <option value="scheduled">Scheduled</option>
                <option value="completed">Completed</option>
                <option value="cancelled">Cancelled</option>
            </select>
        </div>
        <button wire:click="openCreate" class="btn-primary whitespace-nowrap">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Schedule Interview
        </button>
    </div>
    @if($error)
    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-4">{{ $error }}</div>
    @endif
    <div class="card shadow-sm overflow-hidden">
        <table class="w-full">
            <thead><tr class="table-header"><th class="text-left px-3 py-2">Applicant</th><th class="text-left px-3 py-2">Date</th><th class="text-left px-3 py-2">Type</th><th class="text-left px-3 py-2">Status</th><th class="text-left px-3 py-2">Rating</th><th class="text-center px-3 py-2">Actions</th></tr></thead>
            <tbody>
                @forelse($interviews as $interview)
                <tr class="table-row">
                    <td class="px-3 py-2 text-sm font-medium text-slate-900">{{ $interview->applicant?->name ?? '-' }}</td>
                    <td class="px-3 py-2 text-sm text-slate-600">{{ $interview->interview_date?->format('M d, Y h:i A') ?? '-' }}</td>
                    <td class="px-3 py-2 text-sm text-slate-600">{{ ucfirst($interview->interview_type ?? '-') }}</td>
                    <td class="px-3 py-2"><span class="badge-{{ $interview->status == 'completed' ? 'success' : ($interview->status == 'cancelled' ? 'danger' : 'warning') }}">{{ ucfirst($interview->status) }}</span></td>
                    <td class="px-3 py-2 text-sm text-slate-600">{{ $interview->rating ? str_repeat('★', $interview->rating) : '-' }}</td>
                    <td class="px-3 py-2 text-center"><div class="flex items-center justify-center gap-2"><button wire:click="openEdit('{{ $interview->id }}')" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">Edit</button><button wire:click="delete('{{ $interview->id }}')" class="text-red-600 hover:text-red-800 text-sm font-medium">Delete</button></div></td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-3 py-8 text-center text-slate-500">
                    <div class="flex flex-col items-center gap-2">
                        <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        <p class="text-sm">No interviews scheduled.</p>
                    </div>
                </td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-3 py-2 border-t border-slate-200">{{ $interviews->links() }}</div>
    </div>
    @if($showForm)
    <div class="fixed inset-0 z-50 overflow-y-auto" wire:keydown.escape="resetForm">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="fixed inset-0 bg-black/50 backdrop-blur-sm" wire:click="resetForm"></div>
            <div class="relative bg-white rounded-xl shadow-2xl max-w-2xl w-full p-6 max-h-screen overflow-y-auto">
                <div class="flex items-center justify-between mb-5">
                    <h3 class="text-lg font-bold text-slate-900">{{ $editId ? 'Edit Interview' : 'Schedule Interview' }}</h3>
                    <button type="button" wire:click="resetForm" class="text-slate-400 hover:text-slate-600 p-1 rounded-lg hover:bg-slate-100">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
                <form wire:submit="save">
                    <div class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div><label class="block text-sm font-medium text-slate-700 mb-1.5">Applicant *</label><select wire:model="applicantId" class="select-field w-full @error('applicantId') border-red-500 @enderror"><option value="">Select applicant</option>@foreach($applicants as $a)<option value="{{ $a->id }}">{{ $a->name }}</option>@endforeach</select>@error('applicantId') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror</div>
                            <div><label class="block text-sm font-medium text-slate-700 mb-1.5">Interviewer</label><select wire:model="interviewerId" class="select-field w-full"><option value="">Select interviewer</option>@foreach($interviewers as $u)<option value="{{ $u->id }}">{{ $u->name }}</option>@endforeach</select></div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div><label class="block text-sm font-medium text-slate-700 mb-1.5">Date & Time *</label><input type="datetime-local" wire:model="interviewDate" class="input-field w-full @error('interviewDate') border-red-500 @enderror">@error('interviewDate') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror</div>
                            <div><label class="block text-sm font-medium text-slate-700 mb-1.5">Type *</label><select wire:model="interviewType" class="select-field w-full @error('interviewType') border-red-500 @enderror"><option value="">Select type</option><option value="phone">Phone</option><option value="video">Video</option><option value="in-person">In Person</option></select>@error('interviewType') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror</div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div><label class="block text-sm font-medium text-slate-700 mb-1.5">Status</label><select wire:model="status" class="select-field w-full"><option value="scheduled">Scheduled</option><option value="completed">Completed</option><option value="cancelled">Cancelled</option></select></div>
                            <div><label class="block text-sm font-medium text-slate-700 mb-1.5">Rating (1-5)</label><input type="number" wire:model="rating" min="1" max="5" class="input-field w-full"></div>
                        </div>
                        <div><label class="block text-sm font-medium text-slate-700 mb-1.5">Feedback</label><textarea wire:model="feedback" rows="3" class="input-field w-full"></textarea></div>
                    </div>
                    <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-slate-200">
                        <button type="button" wire:click="resetForm" class="px-4 py-2 border border-slate-200 rounded-lg text-sm text-slate-700 hover:bg-slate-50">Cancel</button>
                        <button type="submit" class="btn-primary">{{ $editId ? 'Update' : 'Schedule' }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
</div>
