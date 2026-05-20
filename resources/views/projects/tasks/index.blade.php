@extends('layouts.app')

@section('title', 'Tasks')

@section('content')
    <livewire:projects.tasks-kanban />
    <livewire:projects.timesheet-table />
@endsection