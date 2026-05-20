@extends('layouts.app')
@section('title', 'Anna AI Agent Dashboard')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Anna AI Agent Dashboard</h1>
            <p class="text-sm text-gray-500 mt-1">Monitor tasks, run audits, research competitors, and auto-improve JAY ERP</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="/anna-ai/settings" class="px-4 py-2 border border-gray-300 text-sm rounded-lg hover:bg-gray-50">Provider Settings</a>
            <span class="text-xs text-gray-400 px-3 py-1.5 bg-gray-100 rounded-full flex items-center gap-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                Agent Active
            </span>
        </div>
    </div>

    @livewire('anna-ai.agent-dashboard')
</div>
@endsection
