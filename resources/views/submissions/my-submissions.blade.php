@extends('layouts.app')

@section('title', 'My Submissions')

@section('content')
<div class="row">
    <div class="col-12">
        <h2 class="mb-4">
            <i class="fas fa-video me-2"></i>My Submissions
        </h2>
    </div>
</div>

<div class="row">
    @forelse($submissions as $submission)
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">{{ $submission->interview->title }}</h5>
                    <p class="card-text">
                        <strong>Question:</strong> {{ Str::limit($submission->question->question_text, 50) }}
                    </p>
                    <div class="mb-3">
                        <small class="text-muted">
                            <i class="fas fa-clock me-1"></i>{{ $submission->duration_formatted }}
                        </small>
                        <br>
                        <small class="text-muted">
                            <i class="fas fa-calendar me-1"></i>{{ $submission->created_at->format('M d, Y H:i') }}
                        </small>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="badge bg-{{ $submission->status === 'reviewed' ? 'success' : 'warning' }}">
                            {{ ucfirst($submission->status) }}
                        </span>
                        <a href="{{ route('submissions.show', $submission) }}" class="btn btn-sm btn-primary">
                            View
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="fas fa-video fa-3x text-muted mb-3"></i>
                    <h5>No submissions yet</h5>
                    <p class="text-muted">You haven't submitted any video responses yet.</p>
                    <a href="{{ route('interviews.available') }}" class="btn btn-primary">
                        <i class="fas fa-search me-1"></i>Browse Interviews
                    </a>
                </div>
            </div>
        </div>
    @endforelse
</div>

@if($submissions->hasPages())
    <div class="row">
        <div class="col-12">
            {{ $submissions->links() }}
        </div>
    </div>
@endif
@endsection
