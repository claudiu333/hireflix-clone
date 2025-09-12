@extends('layouts.app')

@section('title', 'Accept Interview Invitation')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header text-center">
                    <h4 class="mb-0">Interview Invitation</h4>
                </div>
                <div class="card-body text-center">
                    <div class="mb-4">
                        <i class="fas fa-envelope-open fa-3x text-primary mb-3"></i>
                        <h5>You've been invited to take an interview!</h5>
                    </div>

                    <div class="mb-4">
                        <h6>{{ $invitation->interview->title }}</h6>
                        @if($invitation->interview->description)
                            <p class="text-muted">{{ $invitation->interview->description }}</p>
                        @endif
                    </div>

                    @if($invitation->message)
                        <div class="alert alert-info">
                            <strong>Personal Message:</strong><br>
                            {{ $invitation->message }}
                        </div>
                    @endif

                    <div class="row text-center mb-4">
                        <div class="col-md-6">
                            <strong>Invited by:</strong><br>
                            {{ $invitation->sender->name }}
                        </div>
                        <div class="col-md-6">
                            <strong>Expires on:</strong><br>
                            {{ $invitation->expires_at->format('M j, Y g:i A') }}
                        </div>
                    </div>

                    <div class="d-flex justify-content-center gap-3">
                        <a href="{{ route('interviews.take', $invitation->interview) }}" class="btn btn-primary btn-lg">
                            <i class="fas fa-play me-2"></i>Start Interview
                        </a>
                        <a href="{{ route('welcome') }}" class="btn btn-outline-secondary btn-lg">
                            <i class="fas fa-home me-2"></i>Go Home
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
