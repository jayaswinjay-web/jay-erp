<div>
    <x-app-page-header>Organization Chart</x-app-page-header>
    <div class="card shadow-sm overflow-hidden">
        <div class="p-4">
            <div class="space-y-3">
                @forelse($employees as $employee)
                    <div class="p-4 bg-slate-50 rounded-lg border border-slate-200 hover:border-indigo-300 transition-colors">
                        <p class="font-semibold text-slate-900">{{ $employee['name'] }}</p>
                        <p class="text-sm text-slate-500 mt-0.5">{{ $employee['position'] }}</p>
                    </div>
                @empty
                    <div class="flex flex-col items-center gap-2 py-12 text-slate-500">
                        <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        <p class="text-sm">No employees found.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
