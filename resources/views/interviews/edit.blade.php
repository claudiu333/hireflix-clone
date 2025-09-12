@extends('layouts.app')

@section('title', 'Edit Interview')

@section('content')
<div class="row">
    <div class="col-12">
        <h2 class="mb-4">
            <i class="fas fa-edit me-2"></i>Edit Interview
        </h2>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('interviews.update', $interview) }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="title" class="form-label">Interview Title</label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" 
                               id="title" name="title" value="{{ old('title', $interview->title) }}" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" name="description" rows="3">{{ old('description', $interview->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="expires_at" class="form-label">Expires At (Optional)</label>
                        <input type="datetime-local" class="form-control @error('expires_at') is-invalid @enderror" 
                               id="expires_at" name="expires_at" 
                               value="{{ old('expires_at', $interview->expires_at ? $interview->expires_at->format('Y-m-d\TH:i') : '') }}">
                        @error('expires_at')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="is_active" name="is_active" 
                               value="1" {{ old('is_active', $interview->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">
                            Active (candidates can take this interview)
                        </label>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>Update Interview
                        </button>
                        <a href="{{ route('interviews.show', $interview) }}" class="btn btn-outline-secondary">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Interview Questions</h5>
                <p class="text-muted">Questions cannot be edited after creation. Create a new interview to modify questions.</p>
                
                @foreach($interview->questions as $index => $question)
                    <div class="border p-3 mb-3 rounded">
                        <h6>Question {{ $index + 1 }}</h6>
                        <p class="small">{{ $question->question_text }}</p>
                        <small class="text-muted">
                            <i class="fas fa-clock me-1"></i>Time limit: {{ $question->time_limit_formatted }}
                        </small>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
