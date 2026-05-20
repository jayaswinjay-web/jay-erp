<div>
    <div class="mb-4">
        <input type="text" wire:model.live="search" placeholder="Search entries..." class="w-full px-3 py-1 border border-gray-300 rounded-md text-sm">
    </div>

    <x-app-table>
        <x-slot name="head">
            <th class="px-3 py-1.5 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
            <th class="px-3 py-1.5 text-left text-xs font-medium text-gray-500 uppercase">Reference</th>
            <th class="px-3 py-1.5 text-left text-xs font-medium text-gray-500 uppercase">Description</th>
            <th class="px-3 py-1.5 text-right text-xs font-medium text-gray-500 uppercase">Amount</th>
        </x-slot>
        <x-slot name="body">
            @foreach($entries as $entry)
                <tr class="hover:bg-gray-50">
                    <td class="px-3 py-1 text-sm text-gray-600">{{ $entry['date'] }}</td>
                    <td class="px-3 py-1 text-sm font-medium text-gray-900">{{ $entry['reference'] }}</td>
                    <td class="px-3 py-1 text-sm text-gray-600">{{ $entry['description'] }}</td>
                    <td class="px-3 py-1 text-sm text-gray-900 text-right">${{ number_format($entry['amount'], 2) }}</td>
                </tr>
            @endforeach
        </x-slot>
    </x-app-table>

    <div class="mt-4">{{ $entries->links() }}</div>
</div>