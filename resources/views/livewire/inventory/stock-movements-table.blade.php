<div>
    <div class="mb-4">
        <input type="text" wire:model.live="search" placeholder="Search movements..." class="w-full px-3 py-1 border border-gray-300 rounded-md text-sm">
    </div>

    <x-app-table>
        <x-slot name="head">
            <th class="px-3 py-1.5 text-left text-xs font-medium text-gray-500 uppercase">Product</th>
            <th class="px-3 py-1.5 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
            <th class="px-3 py-1.5 text-left text-xs font-medium text-gray-500 uppercase">Quantity</th>
            <th class="px-3 py-1.5 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
            <th class="px-3 py-1.5 text-left text-xs font-medium text-gray-500 uppercase">Reference</th>
        </x-slot>
        <x-slot name="body">
            @foreach($movements as $movement)
                <tr class="hover:bg-gray-50">
                    <td class="px-3 py-1 text-sm font-medium text-gray-900">{{ $movement['product'] }}</td>
                    <td class="px-3 py-1">
                        <span class="px-2 py-1 text-xs rounded-full {{ $movement['type'] === 'in' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ ucfirst($movement['type']) }}
                        </span>
                    </td>
                    <td class="px-3 py-1 text-sm text-gray-900">{{ $movement['quantity'] }}</td>
                    <td class="px-3 py-1 text-sm text-gray-600">{{ $movement['date'] }}</td>
                    <td class="px-3 py-1 text-sm text-gray-600">{{ $movement['reference'] }}</td>
                </tr>
            @endforeach
        </x-slot>
    </x-app-table>

    <div class="mt-4">{{ $movements->links() }}</div>
</div>