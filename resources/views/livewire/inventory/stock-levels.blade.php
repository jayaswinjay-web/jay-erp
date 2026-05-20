<div>
    <x-app-page-header>Stock Levels</x-app-page-header>

    <x-app-table>
        <x-slot name="head">
            <th class="px-3 py-1.5 text-left text-xs font-medium text-gray-500 uppercase">Product</th>
            <th class="px-3 py-1.5 text-left text-xs font-medium text-gray-500 uppercase">SKU</th>
            <th class="px-3 py-1.5 text-left text-xs font-medium text-gray-500 uppercase">Current Stock</th>
            <th class="px-3 py-1.5 text-left text-xs font-medium text-gray-500 uppercase">Min Stock</th>
            <th class="px-3 py-1.5 text-left text-xs font-medium text-gray-500 uppercase">Location</th>
            <th class="px-3 py-1.5 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
        </x-slot>
        <x-slot name="body">
            @foreach($products as $product)
                <tr class="hover:bg-gray-50">
                    <td class="px-3 py-1 text-sm font-medium text-gray-900">{{ $product['name'] }}</td>
                    <td class="px-3 py-1 text-sm text-gray-600">{{ $product['sku'] }}</td>
                    <td class="px-3 py-1 text-sm text-gray-900">{{ $product['current_stock'] }}</td>
                    <td class="px-3 py-1 text-sm text-gray-600">{{ $product['min_stock'] }}</td>
                    <td class="px-3 py-1 text-sm text-gray-600">{{ $product['location'] }}</td>
                    <td class="px-3 py-1">
                        @if($product['current_stock'] <= $product['min_stock'])
                            <x-app-badge status="low" />
                        @else
                            <x-app-badge status="active" />
                        @endif
                    </td>
                </tr>
            @endforeach
        </x-slot>
    </x-app-table>
</div>