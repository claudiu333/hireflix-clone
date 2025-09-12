@extends('layouts.app')

@section('title', 'Candidate Dashboard')

@section('content')
<div class="row">
    <div class="col-12">
        <h2 class="mb-4">
            <i class="fas fa-user me-2"></i>Welcome, {{ Auth::user()->name }}!
        </h2>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Available Interviews</h5>
                <a href="{{ route('interviews.available') }}" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body">
                @if($availableInterviews->count() > 0)
                    @foreach($availableInterviews as $interview)
                        <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                            <div>
                                <h6 class="mb-1">{{ $interview->title }}</h6>
                                <small class="text-muted">{{ Str::limit($interview->description, 50) }}</small>
                            </div>
                            <a href="{{ route('interviews.show', $interview) }}" class="btn btn-sm btn-primary">
                                Start
                            </a>
                        </div>
                    @endforeach
                @else
                    <p class="text-muted">No available interviews at the moment.</p>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">My Submissions</h5>
                <a href="{{ route('submissions.my-submissions') }}" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body">
                @if($mySubmissions->count() > 0)
                    @foreach($mySubmissions as $submission)
                        <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                            <div>
                                <h6 class="mb-1">{{ $submission->interview->title }}</h6>
                                <small class="text-muted">{{ $submission->question->question_text }}</small>
                            </div>
                            <span class="badge bg-{{ $submission->status === 'reviewed' ? 'success' : 'warning' }}">
                                {{ ucfirst($submission->status) }}
                            </span>
                        </div>
                    @endforeach
                @else
                    <p class="text-muted">No submissions yet.</p>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <a href="{{ route('interviews.available') }}" class="btn btn-primary w-100">
                            <i class="fas fa-search me-2"></i>Browse Interviews
                        </a>
                    </div>
                    <div class="col-md-4 mb-3">
                        <a href="{{ route('submissions.my-submissions') }}" class="btn btn-outline-primary w-100">
                            <i class="fas fa-video me-2"></i>My Submissions
                        </a>
                    </div>
                    <div class="col-md-4 mb-3">
                        <a href="#" class="btn btn-outline-info w-100">
                            <i class="fas fa-user-edit me-2"></i>Edit Profile
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
