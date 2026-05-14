<div>
    <x-app-page-header>Payroll Run</x-app-page-header>
    <x-app-table>
        <x-slot name="head">
            <th class="px-3 py-1.5 text-left text-xs font-medium text-gray-500 uppercase">Period</th>
            <th class="px-3 py-1.5 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
            <th class="px-3 py-1.5 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
        </x-slot>
        <x-slot name="body">
            @foreach($payrolls as $payroll)
                <tr class="hover:bg-gray-50">
                    <td class="px-3 py-1 text-sm font-medium text-gray-900">{{ $payroll['period'] }}</td>
                    <td class="px-3 py-1 text-sm text-gray-900">${{ number_format($payroll['total'], 2) }}</td>
                    <td class="px-3 py-1"><x-app-badge :status="$payroll['status']" /></td>
                </tr>
            @endforeach
        </x-slot>
    </x-app-table>
</div>