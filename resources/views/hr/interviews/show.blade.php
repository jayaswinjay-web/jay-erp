@extends('layouts.app')

@section('title', 'Interview Details')

@section('content')
<div class="py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-4 flex items-center justify-between">
            <h1 class="text-2xl font-bold text-slate-900">Interview Details</h1>
            <a href="{{ route('interviews.index') }}" class="btn-secondary inline-flex items-center gap-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m0 0h18M14 5h7m0 0v14"></path></svg>
                Back to Interviews
            </a>
        </div>
        <div class="card shadow-sm p-6 space-y-4">
            <div class="grid grid-cols-2 gap-4">
                <div><span class="text-sm text-slate-500">Applicant</span><p class="text-slate-900 font-medium">{{ $interview->applicant?->first_name }} {{ $interview->applicant?->last_name ?? '-' }}</p></div>
                <div><span class="text-sm text-slate-500">Date</span><p class="text-slate-900">{{ $interview->scheduled_date ? \Carbon\Carbon::parse($interview->scheduled_date)->format('M d, Y h:i A') : '-' }}</p></div>
                <div><span class="text-sm text-slate-500">Type</span><p class="text-slate-900">{{ ucfirst($interview->type ?? '-') }}</p></div>
            </div>
            @if($interview->notes)
            <div><span class="text-sm text-slate-500">Notes</span><p class="text-slate-900 mt-1">{{ $interview->notes }}</p></div>
            @endif
        </div>
        <div class="mt-4 flex gap-3">
            <a href="{{ route('interviews.edit', $interview) }}" class="btn-primary">Edit</a>
            <form action="{{ route('interviews.destroy', $interview) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn-secondary text-red-600 hover:text-red-700">Delete</button>
            </form>
        </div>
    </div>
</div>
@endsection
