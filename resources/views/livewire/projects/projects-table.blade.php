<div>
    <div class="mb-4">
        <input type="text" wire:model.live="search" placeholder="Search projects..." class="w-full px-3 py-1 border border-gray-300 rounded-md text-sm">
    </div>

    <x-app-table>
        <x-slot name="head">
            <th class="px-3 py-1.5 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
            <th class="px-3 py-1.5 text-left text-xs font-medium text-gray-500 uppercase">Client</th>
            <th class="px-3 py-1.5 text-left text-xs font-medium text-gray-500 uppercase">Budget</th>
            <th class="px-3 py-1.5 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
            <th class="px-3 py-1.5 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
        </x-slot>
        <x-slot name="body">
            @foreach($projects as $project)
                <tr class="hover:bg-gray-50">
                    <td class="px-3 py-1 text-sm font-medium text-gray-900">{{ $project->name }}</td>
                    <td class="px-3 py-1 text-sm text-gray-600">{{ $project->client?->name ?? $project->client_name ?? '-' }}</td>
                    <td class="px-3 py-1 text-sm text-gray-900">${{ number_format($project->budget ?? 0, 2) }}</td>
                    <td class="px-3 py-1"><x-app-badge :status="$project->status ?? 'draft'" /></td>
                    <td class="px-3 py-1 text-right text-sm">
                        <a href="{{ route('projects.show', $project->id) ?? '#' }}" class="text-blue-600 hover:text-blue-900">Edit</a>
                    </td>
                </tr>
            @endforeach
        </x-slot>
    </x-app-table>

    <div class="mt-4">{{ $projects->links() }}</div>
</div>
