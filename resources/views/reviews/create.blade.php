@extends('layouts.app')

@section('title', 'Review Submission')

@section('content')
<div class="row">
    <div class="col-12">
        <h2 class="mb-4">
            <i class="fas fa-star me-2"></i>Review Submission
        </h2>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Video Response</h5>
                <div class="video-container mb-4">
                    <video controls class="w-100 rounded">
                        <source src="{{ Storage::url($submission->video_path) }}" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                </div>
                
                <div class="row mb-4">
                    <div class="col-md-6">
                        <strong>Candidate:</strong> {{ $submission->candidate_display_name }}
                    </div>
                    <div class="col-md-6">
                        <strong>Duration:</strong> {{ $submission->duration_formatted }}
                    </div>
                </div>
                
                <h6>Question:</h6>
                <p class="border p-3 rounded bg-light">{{ $submission->question->question_text }}</p>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Submit Review</h5>
                
                <form method="POST" action="{{ route('reviews.store', $submission) }}">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="score" class="form-label">Score (1-10)</label>
                        <select class="form-select @error('score') is-invalid @enderror" id="score" name="score" required>
                            <option value="">Select a score</option>
                            @for($i = 1; $i <= 10; $i++)
                                <option value="{{ $i }}" {{ old('score') == $i ? 'selected' : '' }}>
                                    {{ $i }} - {{ $i <= 3 ? 'Poor' : ($i <= 6 ? 'Fair' : ($i <= 8 ? 'Good' : 'Excellent')) }}
                                </option>
                            @endfor
                        </select>
                        @error('score')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="comments" class="form-label">Comments (Optional)</label>
                        <textarea class="form-control @error('comments') is-invalid @enderror" 
                                  id="comments" name="comments" rows="4" 
                                  placeholder="Provide feedback on the candidate's response...">{{ old('comments') }}</textarea>
                        @error('comments')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-star me-1"></i>Submit Review
                        </button>
                        <a href="{{ route('submissions.show', $submission) }}" class="btn btn-outline-secondary">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
