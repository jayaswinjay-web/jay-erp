@extends('layouts.app')
@section('title', 'Timesheets')
@section('content')
<div class="card shadow-sm overflow-hidden">
    <table class="w-full">
        <thead><tr class="table-header"><th class="text-left px-3 py-2">Employee</th><th class="text-left px-3 py-2">Task</th><th class="text-left px-3 py-2">Date</th><th class="text-left px-3 py-2">Hours</th><th class="text-left px-3 py-2">Status</th><th class="text-center px-3 py-2">Actions</th></tr></thead>
        <tbody>
            @forelse($timesheets as $ts)
            <tr class="table-row">
                <td class="px-3 py-2 text-sm text-slate-600">{{ $ts->employee?->name ?? '-' }}</td>
                <td class="px-3 py-2 text-sm text-slate-600">{{ $ts->task?->name ?? '-' }}</td>
                <td class="px-3 py-2 text-sm text-slate-600">{{ $ts->date ? \Carbon\Carbon::parse($ts->date)->format('M d, Y') : '-' }}</td>
                <td class="px-3 py-2 text-sm text-slate-600">{{ $ts->hours }}</td>
                <td class="px-3 py-2"><span class="badge badge-{{ $ts->status === 'approved' ? 'success' : ($ts->status === 'rejected' ? 'danger' : 'warning') }}">{{ ucfirst($ts->status) }}</span></td>
                <td class="px-3 py-2 text-center">
                    @if($ts->status === 'pending')
                    <div class="flex items-center justify-center gap-2">
                        <form method="POST" action="/projects/timesheets/{{ $ts->id }}/approve">{{ csrf_field() }}<button type="submit" class="text-green-600 hover:text-green-800 text-sm font-medium">Approve</button></form>
                        <form method="POST" action="/projects/timesheets/{{ $ts->id }}/reject">{{ csrf_field() }}<button type="submit" class="text-red-600 hover:text-red-800 text-sm font-medium">Reject</button></form>
                    </div>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="px-3 py-8 text-center text-slate-500">
                <div class="flex flex-col items-center gap-2">
                    <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <p class="text-sm">No timesheets found.</p>
                </div>
            </td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-3 py-2 border-t border-slate-200">{{ $timesheets->links() }}</div>
</div>
@endsection
