<div>
    <div class="mb-4">
        <input type="text" wire:model.live="search" placeholder="Search attendance..." class="w-full px-3 py-1 border border-gray-300 rounded-md text-sm">
    </div>

    <x-app-table>
        <x-slot name="head">
            <th class="px-3 py-1.5 text-left text-xs font-medium text-gray-500 uppercase">Employee</th>
            <th class="px-3 py-1.5 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
            <th class="px-3 py-1.5 text-left text-xs font-medium text-gray-500 uppercase">Check In</th>
            <th class="px-3 py-1.5 text-left text-xs font-medium text-gray-500 uppercase">Check Out</th>
            <th class="px-3 py-1.5 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
        </x-slot>
        <x-slot name="body">
            @foreach($attendance as $record)
                <tr class="hover:bg-gray-50">
                    <td class="px-3 py-1 text-sm font-medium text-gray-900">{{ $record->employee?->name ?? $record->employee?->first_name ?? '-' }}</td>
                    <td class="px-3 py-1 text-sm text-gray-600">{{ $record->attendance_date?->format('M d, Y') ?? $record->date ?? '-' }}</td>
                    <td class="px-3 py-1 text-sm text-gray-600">{{ $record->check_in_time ?? $record->check_in ?? '-' }}</td>
                    <td class="px-3 py-1 text-sm text-gray-600">{{ $record->check_out_time ?? $record->check_out ?? '-' }}</td>
                    <td class="px-3 py-1"><x-app-badge :status="$record->status ?? 'present'" /></td>
                </tr>
            @endforeach
        </x-slot>
    </x-app-table>

    <div class="mt-4">{{ $attendance->links() }}</div>
</div>
