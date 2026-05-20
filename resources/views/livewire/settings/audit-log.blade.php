<div>
    <x-app-page-header>Audit Log</x-app-page-header>
    <div class="mb-5">
        <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search audit log..." class="input-field w-full">
    </div>

    <div class="card shadow-sm overflow-hidden">
        <table class="w-full">
            <thead><tr class="table-header"><th class="text-left px-3 py-2">User</th><th class="text-left px-3 py-2">Action</th><th class="text-left px-3 py-2">Date</th></tr></thead>
            <tbody>
                @forelse($logs as $log)
                <tr class="table-row">
                    <td class="px-3 py-2 text-sm font-medium text-slate-900">{{ $log['user'] }}</td>
                    <td class="px-3 py-2 text-sm text-slate-600">{{ $log['action'] }}</td>
                    <td class="px-3 py-2 text-sm text-slate-500">{{ $log['date'] }}</td>
                </tr>
                @empty
                <tr><td colspan="3" class="px-3 py-8 text-center text-slate-500">
                    <div class="flex flex-col items-center gap-2">
                        <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                        <p class="text-sm">No audit logs found.</p>
                    </div>
                </td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-3 py-2 border-t border-slate-200">{{ $logs->links() }}</div>
    </div>
</div>
