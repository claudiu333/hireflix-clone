@extends('layouts.app')

@section('title', 'Invitation Already Accepted')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body text-center">
                    <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                    <h4>Invitation Already Accepted</h4>
                    <p class="text-muted">This interview invitation has already been accepted.</p>
                    <a href="{{ route('welcome') }}" class="btn btn-primary">
                        <i class="fas fa-home me-2"></i>Go Home
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
