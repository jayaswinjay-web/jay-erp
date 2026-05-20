@extends('layouts.app')

@section('title', 'Edit Job Position')

@section('content')
<div class="py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-4 flex items-center justify-between">
            <h1 class="text-2xl font-bold text-slate-900">Edit Job Position</h1>
            <a href="{{ route('job-positions.index') }}" class="btn-secondary inline-flex items-center gap-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m0 0h18M14 5h7m0 0v14"></path></svg>
                Back to Positions
            </a>
        </div>
        <div class="card shadow-sm p-6">
            <form action="{{ route('job-positions.update', $jobPosition) }}" method="POST">
                @csrf @method('PUT')
                <div class="space-y-4">
                    <div>
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-input @error('name') border-red-500 @enderror" value="{{ old('name', $jobPosition->name) }}" required>
                        @error('name')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="form-label">Location</label>
                        <input type="text" name="location" class="form-input @error('location') border-red-500 @enderror" value="{{ old('location', $jobPosition->location) }}">
                        @error('location')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="form-label">Employment Type</label>
                        <select name="employment_type" class="form-select @error('employment_type') border-red-500 @enderror">
                            <option value="full-time" {{ old('employment_type', $jobPosition->employment_type) == 'full-time' ? 'selected' : '' }}>Full-time</option>
                            <option value="part-time" {{ old('employment_type', $jobPosition->employment_type) == 'part-time' ? 'selected' : '' }}>Part-time</option>
                            <option value="contract" {{ old('employment_type', $jobPosition->employment_type) == 'contract' ? 'selected' : '' }}>Contract</option>
                            <option value="internship" {{ old('employment_type', $jobPosition->employment_type) == 'internship' ? 'selected' : '' }}>Internship</option>
                        </select>
                        @error('employment_type')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="form-label">Description</label>
                        <textarea name="description" rows="4" class="form-textarea @error('description') border-red-500 @enderror">{{ old('description', $jobPosition->description ?? '') }}</textarea>
                        @error('description')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div class="flex items-center gap-4">
                        <label class="inline-flex items-center gap-2">
                            <input type="checkbox" name="is_published" value="1" {{ old('is_published', $jobPosition->is_published) ? 'checked' : '' }} class="rounded border-slate-300">
                            <span class="text-sm text-slate-700">Published</span>
                        </label>
                    </div>
                </div>
                <div class="mt-6 flex justify-end gap-3">
                    <a href="{{ route('job-positions.index') }}" class="btn-secondary">Cancel</a>
                    <button type="submit" class="btn-primary">Update Position</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
