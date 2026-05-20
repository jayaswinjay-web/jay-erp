@extends('layouts.app')

@section('title', 'Edit Applicant')

@section('content')
<div class="py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-4 flex items-center justify-between">
            <h1 class="text-2xl font-bold text-slate-900">Edit Applicant</h1>
            <a href="{{ route('applicants.index') }}" class="btn-secondary inline-flex items-center gap-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m0 0h18M14 5h7m0 0v14"></path></svg>
                Back to Applicants
            </a>
        </div>
        <div class="card shadow-sm p-6">
            <form action="{{ route('applicants.update', $applicant) }}" method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="form-label">First Name</label>
                            <input type="text" name="first_name" class="form-input @error('first_name') border-red-500 @enderror" value="{{ old('first_name', $applicant->first_name) }}" required>
                            @error('first_name')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="form-label">Last Name</label>
                            <input type="text" name="last_name" class="form-input @error('last_name') border-red-500 @enderror" value="{{ old('last_name', $applicant->last_name) }}" required>
                            @error('last_name')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-input @error('email') border-red-500 @enderror" value="{{ old('email', $applicant->email) }}">
                            @error('email')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="form-label">Phone</label>
                            <input type="text" name="phone" class="form-input @error('phone') border-red-500 @enderror" value="{{ old('phone', $applicant->phone) }}">
                            @error('phone')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                        </div>
                    </div>
                    <div>
                        <label class="form-label">Job Position</label>
                        <select name="job_position_id" class="form-select @error('job_position_id') border-red-500 @enderror">
                            <option value="">Select position</option>
                            @foreach(\App\Models\JobPosition::where('is_published', true)->get() as $position)
                                <option value="{{ $position->id }}" {{ old('job_position_id', $applicant->job_position_id) == $position->id ? 'selected' : '' }}>{{ $position->name }}</option>
                            @endforeach
                        </select>
                        @error('job_position_id')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="form-label">Stage</label>
                        <select name="stage" class="form-select @error('stage') border-red-500 @enderror">
                            <option value="new" {{ old('stage', $applicant->stage) == 'new' ? 'selected' : '' }}>New</option>
                            <option value="screening" {{ old('stage', $applicant->stage) == 'screening' ? 'selected' : '' }}>Screening</option>
                            <option value="interview" {{ old('stage', $applicant->stage) == 'interview' ? 'selected' : '' }}>Interview</option>
                            <option value="offer" {{ old('stage', $applicant->stage) == 'offer' ? 'selected' : '' }}>Offer</option>
                            <option value="hired" {{ old('stage', $applicant->stage) == 'hired' ? 'selected' : '' }}>Hired</option>
                            <option value="rejected" {{ old('stage', $applicant->stage) == 'rejected' ? 'selected' : '' }}>Rejected</option>
                        </select>
                        @error('stage')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="form-label">Notes</label>
                        <textarea name="notes" rows="4" class="form-textarea @error('notes') border-red-500 @enderror">{{ old('notes', $applicant->notes ?? '') }}</textarea>
                        @error('notes')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div class="mt-6 flex justify-end gap-3">
                    <a href="{{ route('applicants.index') }}" class="btn-secondary">Cancel</a>
                    <button type="submit" class="btn-primary">Update Applicant</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
