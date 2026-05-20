<div>
    <x-app-page-header>Chart of Accounts</x-app-page-header>

    <x-app-table>
        <x-slot name="head">
            <th class="px-3 py-1.5 text-left text-xs font-medium text-gray-500 uppercase">Code</th>
            <th class="px-3 py-1.5 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
            <th class="px-3 py-1.5 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
            <th class="px-3 py-1.5 text-right text-xs font-medium text-gray-500 uppercase">Balance</th>
        </x-slot>
        <x-slot name="body">
            @foreach($accounts as $account)
                <tr class="hover:bg-gray-50">
                    <td class="px-3 py-1 text-sm font-medium text-gray-900">{{ $account['code'] }}</td>
                    <td class="px-3 py-1 text-sm text-gray-600">{{ $account['name'] }}</td>
                    <td class="px-3 py-1 text-sm text-gray-600">{{ $account['type'] }}</td>
                    <td class="px-3 py-1 text-sm text-gray-900 text-right">${{ number_format($account['balance'], 2) }}</td>
                </tr>
            @endforeach
        </x-slot>
    </x-app-table>
</div>