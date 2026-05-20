@extends('layouts.app')

@section('title', 'Applicant Details')

@section('content')
<div class="py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-4 flex items-center justify-between">
            <h1 class="text-2xl font-bold text-slate-900">{{ $applicant->first_name }} {{ $applicant->last_name }}</h1>
            <a href="{{ route('applicants.index') }}" class="btn-secondary inline-flex items-center gap-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m0 0h18M14 5h7m0 0v14"></path></svg>
                Back to Applicants
            </a>
        </div>
        <div class="card shadow-sm p-6 space-y-4">
            <div class="grid grid-cols-2 gap-4">
                <div><span class="text-sm text-slate-500">Name</span><p class="text-slate-900 font-medium">{{ $applicant->first_name }} {{ $applicant->last_name }}</p></div>
                <div><span class="text-sm text-slate-500">Email</span><p class="text-slate-900">{{ $applicant->email ?? '-' }}</p></div>
                <div><span class="text-sm text-slate-500">Phone</span><p class="text-slate-900">{{ $applicant->phone ?? '-' }}</p></div>
                <div><span class="text-sm text-slate-500">Stage</span><p><span class="badge-info">{{ ucfirst($applicant->stage ?? 'new') }}</span></p></div>
            </div>
            @if($applicant->notes)
            <div><span class="text-sm text-slate-500">Notes</span><p class="text-slate-900 mt-1">{{ $applicant->notes }}</p></div>
            @endif
        </div>
        <div class="mt-4 flex gap-3">
            <a href="{{ route('applicants.edit', $applicant) }}" class="btn-primary">Edit</a>
            <form action="{{ route('applicants.destroy', $applicant) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn-secondary text-red-600 hover:text-red-700">Delete</button>
            </form>
        </div>
    </div>
</div>
@endsection
