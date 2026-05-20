@extends('layouts.app')

@section('title', 'Applicants Kanban')

@section('content')
<div class="py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Recruitment Pipeline</h1>
                <p class="text-slate-500 mt-1">Track applicants through the hiring process</p>
            </div>
            <a href="{{ route('applicants.index') }}" class="btn-secondary inline-flex items-center gap-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path></svg>
                Table View
            </a>
        </div>
        <div class="flex gap-6 overflow-x-auto pb-4">
            @php
                $stages = ['new' => 'New', 'screening' => 'Screening', 'interview' => 'Interview', 'offer' => 'Offer', 'hired' => 'Hired', 'rejected' => 'Rejected'];
            @endphp
            @foreach($stages as $stage => $label)
            <div class="min-w-[280px] flex-1">
                <div class="flex items-center justify-between mb-3">
                    <h2 class="text-sm font-semibold text-slate-700">{{ $label }}</h2>
                    <span class="badge-secondary">{{ $applicants->where('stage', $stage)->count() }}</span>
                </div>
                <div class="space-y-3">
                    @foreach($applicants->where('stage', $stage) as $applicant)
                    <a href="{{ route('applicants.show', $applicant) }}" class="card shadow-sm p-4 hover:shadow-md transition-shadow block">
                        <h3 class="text-sm font-medium text-slate-900">{{ $applicant->first_name }} {{ $applicant->last_name }}</h3>
                        @if($applicant->email)
                        <p class="text-xs text-slate-500 mt-1">{{ $applicant->email }}</p>
                        @endif
                    </a>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
