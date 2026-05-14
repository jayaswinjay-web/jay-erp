@extends('layouts.app')

@section('title', 'Shared Dashboards')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-6">
    <h1 class="text-2xl font-bold mb-6">Shared With Me</h1>
    
    @if($sharedDashboards->isEmpty())
        <div class="bg-white rounded-lg shadow p-8 text-center">
            <p class="text-gray-500">No dashboards shared with you yet.</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($sharedDashboards as $dashboard)
                <div class="bg-white rounded-lg shadow hover:shadow-lg transition p-6">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h3 class="font-semibold text-lg">{{ $dashboard->name }}</h3>
                            <p class="text-sm text-gray-500">{{ $dashboard->user->name ?? 'Unknown' }}</p>
                        </div>
                        @if($dashboard->pivot->can_edit)
                            <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded">Can Edit</span>
                        @else
                            <span class="px-2 py-1 bg-gray-100 text-gray-500 text-xs rounded">View Only</span>
                        @endif
                    </div>
                    
                    @if($dashboard->description)
                        <p class="text-sm text-gray-600 mb-4">{{ $dashboard->description }}</p>
                    @endif
                    
                    <a href="{{ route('dashboard.index') }}" class="text-sm text-blue-600 hover:text-blue-800">
                        View Dashboard →
                    </a>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
