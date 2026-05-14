@extends('layouts.app')

@section('title', 'Employees')

@section('content')
    <livewire:hr.employees-table />
    <livewire:hr.org-chart />
@endsection