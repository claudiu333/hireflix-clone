@extends('layouts.app')

@section('title', 'Available Interviews')

@section('content')
<div class="row">
    <div class="col-12">
        <h2 class="mb-4">
            <i class="fas fa-search me-2"></i>Available Interviews
        </h2>
    </div>
</div>

<div class="row">
    @forelse($interviews as $interview)
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">{{ $interview->title }}</h5>
                    <p class="card-text">{{ Str::limit($interview->description, 100) }}</p>
                    <div class="mb-3">
                        <small class="text-muted">
                            <i class="fas fa-question-circle me-1"></i>{{ $interview->questions_count ?? $interview->questions->count() }} questions
                        </small>
                        <br>
                        <small class="text-muted">
                            <i class="fas fa-clock me-1"></i>{{ $interview->questions->sum('time_limit') / 60 }} minutes total
                        </small>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="badge bg-success">Available</span>
                            @auth
                                @if(isset($attemptedIds) && $attemptedIds->contains($interview->id))
                                    <span class="badge bg-secondary ms-1">Attempted</span>
                                @endif
                            @endauth
                            @if($interview->is_public)
                                <span class="badge bg-info ms-1">Public</span>
                            @endif
                        </div>
                        @auth
                            @php($isAttempted = isset($attemptedIds) && $attemptedIds->contains($interview->id))
                            @if($isAttempted)
                                <button class="btn btn-outline-secondary" disabled>
                                    <i class="fas fa-check me-1"></i>Attempted
                                </button>
                            @else
                                <a href="{{ route('interviews.take', $interview) }}" class="btn btn-primary">
                                    <i class="fas fa-play me-1"></i>Start Interview
                                </a>
                            @endif
                        @else
                            @if($interview->is_public)
                                <a href="{{ route('submissions.create-guest', $interview) }}" class="btn btn-primary">
                                    <i class="fas fa-play me-1"></i>Take Interview
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="btn btn-outline-primary">
                                    <i class="fas fa-sign-in-alt me-1"></i>Login Required
                                </a>
                            @endif
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="fas fa-search fa-3x text-muted mb-3"></i>
                    <h5>No available interviews</h5>
                    <p class="text-muted">Check back later for new interview opportunities.</p>
                </div>
            </div>
        </div>
    @endforelse
</div>

@if($interviews->hasPages())
    <div class="row">
        <div class="col-12">
            {{ $interviews->links() }}
        </div>
    </div>
@endif
@endsection
