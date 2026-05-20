@extends('layouts.app')

@section('title', 'Schedule Interview')

@section('content')
<div class="py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-4 flex items-center justify-between">
            <h1 class="text-2xl font-bold text-slate-900">Schedule Interview</h1>
            <a href="{{ route('applicants.index') }}" class="btn-secondary inline-flex items-center gap-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m0 0h18M14 5h7m0 0v14"></path></svg>
                Back to Applicants
            </a>
        </div>
        <div class="card shadow-sm p-6">
            <form action="{{ route('interviews.store') }}" method="POST">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label class="form-label">Applicant</label>
                        <select name="applicant_id" class="form-select @error('applicant_id') border-red-500 @enderror">
                            <option value="">Select applicant</option>
                            @foreach(\App\Models\Applicant::all() as $applicant)
                                <option value="{{ $applicant->id }}" {{ old('applicant_id') == $applicant->id ? 'selected' : '' }}>{{ $applicant->first_name }} {{ $applicant->last_name }}</option>
                            @endforeach
                        </select>
                        @error('applicant_id')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="form-label">Date</label>
                            <input type="datetime-local" name="scheduled_date" class="form-input @error('scheduled_date') border-red-500 @enderror" value="{{ old('scheduled_date') }}" required>
                            @error('scheduled_date')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="form-label">Type</label>
                            <select name="type" class="form-select @error('type') border-red-500 @enderror">
                                <option value="phone" {{ old('type') == 'phone' ? 'selected' : '' }}>Phone</option>
                                <option value="video" {{ old('type') == 'video' ? 'selected' : '' }}>Video</option>
                                <option value="in-person" {{ old('type') == 'in-person' ? 'selected' : '' }}>In Person</option>
                            </select>
                            @error('type')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                        </div>
                    </div>
                    <div>
                        <label class="form-label">Notes</label>
                        <textarea name="notes" rows="4" class="form-textarea @error('notes') border-red-500 @enderror">{{ old('notes') }}</textarea>
                        @error('notes')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div class="mt-6 flex justify-end gap-3">
                    <a href="{{ route('applicants.index') }}" class="btn-secondary">Cancel</a>
                    <button type="submit" class="btn-primary">Schedule Interview</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
