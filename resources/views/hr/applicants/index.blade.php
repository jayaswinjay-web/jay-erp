@extends('layouts.app')

@section('title', 'Applicants')

@section('content')
<div class="py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <livewire:hr.applicants-table />
    </div>
</div>
@endsection
