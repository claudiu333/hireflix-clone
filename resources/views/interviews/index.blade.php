@extends('layouts.app')

@section('title', 'Interviews')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-clipboard-list me-2"></i>Interviews</h2>
            <a href="{{ route('interviews.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i>Create Interview
            </a>
        </div>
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
                            <i class="fas fa-user me-1"></i>Created by {{ $interview->creator->name }}
                        </small>
                        <br>
                        <small class="text-muted">
                            <i class="fas fa-calendar me-1"></i>{{ $interview->created_at->format('M d, Y') }}
                        </small>
                        <br>
                        @if($interview->is_public)
                            <span class="badge bg-info mt-2"><i class="fas fa-globe me-1"></i>Public</span>
                        @endif
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="badge bg-{{ $interview->isActive() ? 'success' : 'secondary' }}">
                            {{ $interview->isActive() ? 'Active' : 'Inactive' }}
                        </span>
                        <div>
                            <a href="{{ route('interviews.show', $interview) }}" class="btn btn-sm btn-outline-primary">
                                View
                            </a>
                            <a href="{{ route('interviews.edit', $interview) }}" class="btn btn-sm btn-outline-secondary">
                                Edit
                            </a>
                            @if($interview->is_public)
                                <button type="button" class="btn btn-sm btn-outline-success" onclick="navigator.clipboard.writeText('{{ route('submissions.create-guest', $interview) }}'); this.innerText='Copied!'; setTimeout(()=>this.innerText='Copy Public URL', 1500);">
                                    Copy Public URL
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="fas fa-clipboard-list fa-3x text-muted mb-3"></i>
                    <h5>No interviews found</h5>
                    <p class="text-muted">Create your first interview to get started.</p>
                    <a href="{{ route('interviews.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i>Create Interview
                    </a>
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
