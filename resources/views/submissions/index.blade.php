@extends('layouts.app')

@section('title', 'Submissions')

@section('content')
<div class="row">
    <div class="col-12">
        <h2 class="mb-4">
            <i class="fas fa-video me-2"></i>Submissions
        </h2>
    </div>
</div>

<div class="row">
    @forelse($attempts as $attempt)
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">{{ $attempt->candidate_name }}</h5>
                    @if($attempt->is_guest)
                        <span class="badge bg-info mb-2">Guest: {{ $attempt->candidate_email }}</span>
                    @endif
                    <p class="card-text">
                        <strong>Interview:</strong> {{ $attempt->interview_title }}<br>
                        <strong>Answered:</strong> {{ $attempt->answers_count }}
                    </p>
                    <div class="mb-3">
                        <small class="text-muted">
                            <i class="fas fa-calendar me-1"></i>{{ \Carbon\Carbon::parse($attempt->last_submitted_at)->format('M d, Y H:i') }}
                        </small>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        @php($isReviewed = ($attempt->reviewed_count ?? 0) >= ($attempt->answers_count ?? 0) && ($attempt->answers_count ?? 0) > 0)
                        <span class="badge bg-{{ $isReviewed ? 'success' : 'warning' }}">{{ $isReviewed ? 'Reviewed' : 'Pending Review' }}</span>
                        <div>
                            <a href="{{ route('submissions.show', $attempt->submission_id) }}" class="btn btn-sm btn-primary">
                                View
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="fas fa-video fa-3x text-muted mb-3"></i>
                    <h5>No submissions found</h5>
                    <p class="text-muted">No candidate submissions available for review.</p>
                </div>
            </div>
        </div>
    @endforelse
</div>

@if($attempts->hasPages())
    <div class="row">
        <div class="col-12">
            {{ $attempts->links() }}
        </div>
    </div>
@endif
@endsection
