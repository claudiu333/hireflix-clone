@extends('layouts.app')

@section('title', 'Email Mismatch')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body text-center">
                    <i class="fas fa-exclamation-triangle fa-3x text-warning mb-3"></i>
                    <h4>Email Mismatch</h4>
                    <p class="text-muted">
                        This invitation was sent to <strong>{{ $invitation->candidate_email }}</strong>, 
                        but you are logged in as <strong>{{ Auth::user()->email }}</strong>.
                    </p>
                    <p class="text-muted">Please log out and log in with the correct email address, or contact the sender.</p>
                    
                    <div class="d-flex justify-content-center gap-3">
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-outline-primary">
                                <i class="fas fa-sign-out-alt me-2"></i>Log Out
                            </button>
                        </form>
                        <a href="{{ route('home') }}" class="btn btn-secondary">
                            <i class="fas fa-home me-2"></i>Go Home
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
