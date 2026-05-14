<div>
    <x-app-page-header>Trial Balance</x-app-page-header>

    <x-app-table>
        <x-slot name="head">
            <th class="px-3 py-1.5 text-left text-xs font-medium text-gray-500 uppercase">Code</th>
            <th class="px-3 py-1.5 text-left text-xs font-medium text-gray-500 uppercase">Account</th>
            <th class="px-3 py-1.5 text-right text-xs font-medium text-gray-500 uppercase">Debit</th>
            <th class="px-3 py-1.5 text-right text-xs font-medium text-gray-500 uppercase">Credit</th>
        </x-slot>
        <x-slot name="body">
            @foreach($accounts as $account)
                <tr class="hover:bg-gray-50">
                    <td class="px-3 py-1 text-sm font-medium text-gray-900">{{ $account['code'] }}</td>
                    <td class="px-3 py-1 text-sm text-gray-600">{{ $account['name'] }}</td>
                    <td class="px-3 py-1 text-sm text-gray-900 text-right">${{ number_format($account['debit'], 2) }}</td>
                    <td class="px-3 py-1 text-sm text-gray-900 text-right">${{ number_format($account['credit'], 2) }}</td>
                </tr>
            @endforeach
            <tr class="font-bold bg-gray-50">
                <td colspan="2" class="px-3 py-1 text-sm text-gray-900">Totals</td>
                <td class="px-3 py-1 text-sm text-gray-900 text-right">${{ number_format($this->totalDebit, 2) }}</td>
                <td class="px-3 py-1 text-sm text-gray-900 text-right">${{ number_format($this->totalCredit, 2) }}</td>
            </tr>
        </x-slot>
    </x-app-table>
</div>