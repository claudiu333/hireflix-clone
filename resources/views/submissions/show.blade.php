@extends('layouts.app')

@section('title', 'Submission Details')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Submission Details</h2>
            <a href="{{ route('submissions.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i>Back
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">All Responses</h5>
                @forelse($answers as $answer)
                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <strong>Question:</strong>
                            <small class="text-muted">{{ $answer->created_at->format('M d, Y H:i') }}</small>
                        </div>
                        <p class="mb-2">{{ $answer->question->question_text }}</p>
                        <div class="video-container">
                            <video controls class="w-100 rounded">
                                <source src="{{ Storage::url($answer->video_path) }}" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>
                        </div>

                        @php($existingReview = $answer->reviews->first())
                        <div class="mt-2 d-flex justify-content-between align-items-center">
                            <div>
                                @if($existingReview)
                                    <span class="badge bg-success">Reviewed: {{ $existingReview->score }}/10</span>
                                @else
                                    <span class="badge bg-warning">Not reviewed</span>
                                @endif
                            </div>
                            @if(auth()->user()->isReviewer() || auth()->user()->isAdmin())
                                <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="collapse" data-bs-target="#review-form-{{ $answer->id }}">{{ $existingReview ? 'Edit Review' : 'Add Review' }}</button>
                            @endif
                        </div>

                        @if(auth()->user()->isReviewer() || auth()->user()->isAdmin())
                        <div id="review-form-{{ $answer->id }}" class="collapse mt-2">
                            <form method="POST" action="{{ route('reviews.store', $answer) }}">
                                @csrf
                                <div class="row g-2 align-items-end">
                                    <div class="col-auto">
                                        <label class="form-label mb-0">Score</label>
                                        <select name="score" class="form-select form-select-sm" required>
                                            @for($i=1;$i<=10;$i++)
                                                <option value="{{ $i }}" {{ ($existingReview && $existingReview->score==$i)?'selected':'' }}>{{ $i }}</option>
                                            @endfor
                                        </select>
                                    </div>
                                    <div class="col">
                                        <label class="form-label mb-0">Comments</label>
                                        <input type="text" name="comments" value="{{ $existingReview->comments ?? '' }}" class="form-control form-control-sm" placeholder="Optional comment" />
                                    </div>
                                    <div class="col-auto">
                                        <button class="btn btn-sm btn-primary" type="submit">Save</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        @endif
                    </div>
                @empty
                    <p class="text-muted">No responses found.</p>
                @endforelse
                
                <div class="row mb-4">
                    <div class="col-md-6">
                        <strong>Candidate:</strong> {{ $submission->candidate_display_name }}
                        @if($submission->isGuestSubmission())
                            <span class="badge bg-info ms-2">{{ $submission->candidate_display_email }}</span>
                        @endif
                    </div>
                    <div class="col-md-6">
                        <strong>Average Score:</strong> 
                        @if(!is_null($avgScore))
                            <span class="badge bg-success">{{ number_format($avgScore, 1) }}/10</span>
                        @else
                            <span class="badge bg-secondary">N/A</span>
                        @endif
                    </div>
                </div>
                
                <div class="row mb-4">
                    <div class="col-md-6">
                        <strong>Interview:</strong> {{ $submission->interview->title }}
                    </div>
                    <div class="col-md-6">
                        <strong>Status:</strong> 
                        <span class="badge bg-{{ $submission->status === 'reviewed' ? 'success' : 'warning' }}">
                            {{ ucfirst($submission->status) }}
                        </span>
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
                <h5 class="card-title">Review Information</h5>

                @if(isset($allReviews) && $allReviews->count() > 0)
                    @foreach($allReviews as $review)
                        <div class="border p-3 mb-3 rounded">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <strong>{{ optional($review->reviewer)->name ?? 'Reviewer' }}</strong>
                                <span class="badge bg-primary">{{ $review->score }}/10</span>
                            </div>
                            @if($review->comments)
                                <p class="small mb-0">{{ $review->comments }}</p>
                            @endif
                            <small class="text-muted">{{ $review->created_at->format('M d, Y H:i') }}</small>
                        </div>
                    @endforeach

                    <div class="mt-3">
                        <strong>Average Score ({{ $reviewCount }} reviews):</strong>
                        @if(!is_null($avgScore))
                            <span class="badge bg-success">{{ number_format($avgScore, 1) }}/10</span>
                        @else
                            <span class="badge bg-secondary">N/A</span>
                        @endif
                    </div>
                @else
                    <p class="text-muted">No reviews yet.</p>
                @endif
                
                @if(auth()->user()->isReviewer() && $submission->status !== 'reviewed')
                    <div class="mt-3">
                        <a href="{{ route('reviews.create', $submission) }}" class="btn btn-primary w-100">
                            <i class="fas fa-star me-1"></i>Add Review
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
