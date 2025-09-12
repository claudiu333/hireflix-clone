@extends('layouts.app')

@section('title', $interview->title)

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>{{ $interview->title }}</h2>
            @if(auth()->user()->isAdmin() || auth()->user()->isReviewer())
                <div>
                    <a href="{{ route('interviews.edit', $interview) }}" class="btn btn-outline-primary">
                        <i class="fas fa-edit me-1"></i>Edit
                    </a>
                    <a href="{{ route('interviews.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1"></i>Back
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Description</h5>
                <p class="card-text">{{ $interview->description ?: 'No description provided.' }}</p>
                
                <div class="row mb-4">
                    <div class="col-md-6">
                        <strong>Created by:</strong> {{ $interview->creator->name }}
                    </div>
                    <div class="col-md-6">
                        <strong>Status:</strong> 
                        <span class="badge bg-{{ $interview->isActive() ? 'success' : 'secondary' }}">
                            {{ $interview->isActive() ? 'Active' : 'Inactive' }}
                        </span>
                    </div>
                </div>

                @if($interview->expires_at)
                    <div class="row mb-4">
                        <div class="col-12">
                            <strong>Expires:</strong> {{ $interview->expires_at->format('M d, Y H:i') }}
                        </div>
                    </div>
                @endif

                <h5 class="card-title">Questions ({{ $interview->questions->count() }})</h5>
                @foreach($interview->questions as $index => $question)
                    <div class="border p-3 mb-3 rounded">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="flex-grow-1">
                                <h6>Question {{ $index + 1 }}</h6>
                                <p class="mb-2">{{ $question->question_text }}</p>
                                <small class="text-muted">
                                    <i class="fas fa-clock me-1"></i>Time limit: {{ $question->time_limit_formatted }}
                                </small>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Interview Details</h5>
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <i class="fas fa-question-circle text-primary me-2"></i>
                        <strong>{{ $interview->questions->count() }}</strong> questions
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-clock text-warning me-2"></i>
                        <strong>{{ round($interview->questions->sum('time_limit') / 60) }}</strong> minutes total
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-calendar text-info me-2"></i>
                        Created {{ $interview->created_at->format('M d, Y') }}
                    </li>
                </ul>
                
                @if(auth()->user()->isCandidate() && $interview->isActive())
                    <div class="d-grid">
                        <a href="{{ route('interviews.take', $interview) }}" class="btn btn-primary btn-lg">
                            <i class="fas fa-play me-2"></i>Start Interview
                        </a>
                    </div>
                @elseif(auth()->user()->isAdmin() || auth()->user()->isReviewer())
                    <div class="d-grid gap-2">
                        <a href="{{ route('invitations.create', $interview) }}" class="btn btn-primary">
                            <i class="fas fa-paper-plane me-2"></i>Send Invitation
                        </a>
                        <a href="{{ route('invitations.index') }}" class="btn btn-outline-info">
                            <i class="fas fa-envelope me-2"></i>View Invitations
                        </a>
                        <a href="{{ route('submissions.index', ['interview' => $interview->id]) }}" class="btn btn-outline-primary">
                            <i class="fas fa-video me-2"></i>View Submissions
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
