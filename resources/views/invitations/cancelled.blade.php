@extends('layouts.app')

@section('title', 'Invitation Cancelled')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body text-center">
                    <i class="fas fa-times-circle fa-3x text-danger mb-3"></i>
                    <h4>Invitation Cancelled</h4>
                    <p class="text-muted">This interview invitation has been cancelled by the sender.</p>
                    <a href="{{ route('welcome') }}" class="btn btn-primary">
                        <i class="fas fa-home me-2"></i>Go Home
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
