@extends('layouts.app')

@section('title', 'Reports')

@section('content')
    <div class="p-6">
        <h1 class="text-2xl font-bold text-gray-900 mb-6">Reports</h1>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($reports as $report)
            <div class="bg-white rounded-lg border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ $report['name'] }}</h3>
                <p class="text-sm text-gray-600 mb-4">{{ $report['description'] }}</p>
                <span class="text-xs text-gray-500">{{ $report['category'] }}</span>
                <form method="POST" action="{{ route('reports.generate') }}" class="mt-4">
                    @csrf
                    <input type="hidden" name="report_type" value="{{ $report['id'] }}">
                    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm hover:bg-indigo-700">
                        Generate
                    </button>
                </form>
            </div>
            @endforeach
        </div>
    </div>
@endsection