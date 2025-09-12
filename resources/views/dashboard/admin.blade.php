@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="row">
    <div class="col-12">
        <h2 class="mb-4">
            <i class="fas fa-tachometer-alt me-2"></i>Admin Dashboard
        </h2>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Recent Interviews</h5>
                <a href="{{ route('interviews.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body">
                @if($interviews->count() > 0)
                    @foreach($interviews as $interview)
                        <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                            <div>
                                <h6 class="mb-1">{{ $interview->title }}</h6>
                                <small class="text-muted">Created by {{ $interview->creator->name }}</small>
                            </div>
                            <span class="badge bg-{{ $interview->isActive() ? 'success' : 'secondary' }}">
                                {{ $interview->isActive() ? 'Active' : 'Inactive' }}
                            </span>
                        </div>
                    @endforeach
                @else
                    <p class="text-muted">No interviews created yet.</p>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Recent Submissions</h5>
                <a href="{{ route('submissions.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body">
                @if($submissions->count() > 0)
                    @foreach($submissions as $submission)
                        <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                            <div>
                                <h6 class="mb-1">{{ $submission->candidate_display_name }}</h6>
                                <small class="text-muted">{{ $submission->interview->title }}</small>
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
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('interviews.create') }}" class="btn btn-primary w-100">
                            <i class="fas fa-plus me-2"></i>Create Interview
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('interviews.index') }}" class="btn btn-outline-primary w-100">
                            <i class="fas fa-list me-2"></i>Manage Interviews
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('submissions.index') }}" class="btn btn-outline-success w-100">
                            <i class="fas fa-video me-2"></i>Review Submissions
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="#" class="btn btn-outline-info w-100">
                            <i class="fas fa-chart-bar me-2"></i>Analytics
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
