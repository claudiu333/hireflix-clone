@extends('layouts.app')

@section('title', 'Submission Successful')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body text-center">
                    <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                    <h4>Submission Successful!</h4>
                    <p class="text-muted">Your interview response has been submitted successfully.</p>
                    
                    <div class="alert alert-info">
                        <h6>Submission Details:</h6>
                        <p class="mb-1"><strong>Interview:</strong> {{ $submission->interview->title }}</p>
                        <p class="mb-1"><strong>Question:</strong> {{ Str::limit($submission->question->question_text, 100) }}</p>
                        <p class="mb-1"><strong>Duration:</strong> {{ $submission->duration_formatted }}</p>
                        <p class="mb-0"><strong>Submitted:</strong> {{ $submission->created_at->format('M j, Y g:i A') }}</p>
                    </div>
                    
                    <div class="d-flex justify-content-center gap-3">
                        <a href="{{ route('interviews.available') }}" class="btn btn-primary">
                            <i class="fas fa-list me-2"></i>View More Interviews
                        </a>
                        <a href="{{ route('home') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-home me-2"></i>Go Home
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
