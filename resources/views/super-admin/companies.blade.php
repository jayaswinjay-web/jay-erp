<div class="p-6">
    <div class="mb-6">
        <h2 class="text-xl font-bold text-slate-900">All Companies</h2>
        <p class="text-sm text-slate-500">Companies using JAY ERP</p>
    </div>

    <div class="bg-white border border-slate-200 rounded-lg overflow-hidden">
        <table class="w-full">
            <thead class="bg-slate-50">
                <tr>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-slate-600 uppercase">Company</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-slate-600 uppercase">Industry</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-slate-600 uppercase">Users</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-slate-600 uppercase">Status</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-slate-600 uppercase">Created</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($companies as $company)
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3">
                        <div class="text-sm font-medium text-slate-900">{{ $company->name }}</div>
                        <div class="text-xs text-slate-500">{{ $company->email }}</div>
                    </td>
                    <td class="px-4 py-3 text-sm text-slate-600">{{ ucfirst($company->industry ?? '-') }}</td>
                    <td class="px-4 py-3 text-sm text-slate-600">{{ $company->users_count }}</td>
                    <td class="px-4 py-3">
                        @if($company->status === 'active')
                        <span class="px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">Active</span>
                        @elseif($company->status === 'inactive')
                        <span class="px-2 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-800">Inactive</span>
                        @else
                        <span class="px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">Suspended</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-sm text-slate-600">{{ $company->created_at?->format('M d, Y') }}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">No companies yet</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-4 py-3 border-t border-slate-200">{{ $companies->links() }}</div>
    </div>
</div>