<div>
    <div class="flex items-center justify-between mb-5">
        <h3 class="text-lg font-bold text-slate-900">Roles & Permissions</h3>
        <button wire:click="save" class="btn-primary" @if($saving) disabled @endif>
            @if($saving) Saving... @else Save Permissions @endif
        </button>
    </div>

    @if($saved)
        <div class="mb-4 bg-green-50 border border-green-200 text-green-700 px-4 py-2 rounded-lg text-sm">Permissions saved successfully!</div>
    @endif

    <div class="card shadow-sm overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="table-header">
                    <th class="text-left px-3 py-2 sticky left-0 bg-slate-50 z-10 min-w-48">Permission / Role</th>
                    @foreach($roles as $role)
                        <th class="text-center px-3 py-2 min-w-32">
                            {{ $role['name'] }}
                            <span class="block text-xs text-slate-400 font-normal">{{ count($matrix[$role['id']] ?? []) }} perms</span>
                        </th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach($permissionGroups as $group => $perms)
                    <tr class="bg-slate-100">
                        <td colspan="{{ count($roles) + 1 }}" class="px-3 py-2 text-xs font-bold text-slate-700 uppercase sticky left-0 bg-slate-100">{{ str_replace('_', ' ', ucfirst($group)) }}</td>
                    </tr>
                    @foreach($perms as $perm)
                        <tr class="table-row">
                            <td class="px-3 py-2 text-sm text-slate-700 sticky left-0 bg-white">{{ ucwords(str_replace($group, '', $perm->name)) }}</td>
                            @foreach($roles as $role)
                                <td class="px-3 py-2 text-center">
                                    <input type="checkbox" 
                                        wire:change="togglePermission({{ $role['id'] }}, '{{ $perm->name }}')" 
                                        @if(in_array($perm->name, $matrix[$role['id']] ?? [])) checked @endif 
                                        class="w-4 h-4 text-indigo-600 rounded border-slate-300 focus:ring-indigo-500 cursor-pointer">
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                @endforeach
            </tbody>
        </table>
    </div>
</div>
