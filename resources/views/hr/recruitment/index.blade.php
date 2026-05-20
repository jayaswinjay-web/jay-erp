@extends('layouts.app')

@section('title', 'Recruitment')

@section('content')
<div class="mb-5">
    <h3 class="text-lg font-bold text-slate-900">Job Positions</h3>
</div>
<livewire:hr.job-positions-table />
<div class="mt-8 mb-5">
    <h3 class="text-lg font-bold text-slate-900">Applicants Pipeline</h3>
</div>
<livewire:hr.applicants-table />
@endsection
