@extends('layouts.app')

@section('title', 'Projects')

@section('content')
    <livewire:projects.projects-table />
    <livewire:projects.tasks-kanban />
@endsection