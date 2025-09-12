@extends('layouts.app')

@section('title', 'Create Interview')

@section('content')
<div class="row">
    <div class="col-12">
        <h2 class="mb-4">
            <i class="fas fa-plus me-2"></i>Create New Interview
        </h2>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('interviews.store') }}">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="title" class="form-label">Interview Title</label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" 
                               id="title" name="title" value="{{ old('title') }}" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" name="description" rows="3">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="expires_at" class="form-label">Expires At (Optional)</label>
                        <input type="datetime-local" class="form-control @error('expires_at') is-invalid @enderror" 
                               id="expires_at" name="expires_at" value="{{ old('expires_at') }}">
                        @error('expires_at')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="is_public" name="is_public" value="1" {{ old('is_public') ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_public">
                                Make this interview public (anyone can take it without invitation)
                            </label>
                        </div>
                        @error('is_public')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Questions</label>
                        <div id="questions-container">
                            <div class="question-item border p-3 mb-3 rounded">
                                <div class="row">
                                    <div class="col-md-8">
                                        <label class="form-label">Question 1</label>
                                        <textarea class="form-control" name="questions[0][question_text]" 
                                                  rows="2" placeholder="Enter your question here..." required></textarea>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Time Limit (seconds)</label>
                                        <input type="number" class="form-control" name="questions[0][time_limit]" 
                                               value="300" min="30" max="1800" required>
                                    </div>
                                    <div class="col-md-1 d-flex align-items-end">
                                        <button type="button" class="btn btn-outline-danger btn-sm remove-question" 
                                                style="display: none;">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <button type="button" class="btn btn-outline-primary" id="add-question">
                            <i class="fas fa-plus me-1"></i>Add Question
                        </button>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>Create Interview
                        </button>
                        <a href="{{ route('interviews.index') }}" class="btn btn-outline-secondary">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    let questionCount = 1;
    
    document.getElementById('add-question').addEventListener('click', function() {
        const container = document.getElementById('questions-container');
        const questionItem = document.createElement('div');
        questionItem.className = 'question-item border p-3 mb-3 rounded';
        questionItem.innerHTML = `
            <div class="row">
                <div class="col-md-8">
                    <label class="form-label">Question ${questionCount + 1}</label>
                    <textarea class="form-control" name="questions[${questionCount}][question_text]" 
                              rows="2" placeholder="Enter your question here..." required></textarea>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Time Limit (seconds)</label>
                    <input type="number" class="form-control" name="questions[${questionCount}][time_limit]" 
                           value="300" min="30" max="1800" required>
                </div>
                <div class="col-md-1 d-flex align-items-end">
                    <button type="button" class="btn btn-outline-danger btn-sm remove-question">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        `;
        container.appendChild(questionItem);
        questionCount++;
        
        // Show remove buttons for all questions
        document.querySelectorAll('.remove-question').forEach(btn => {
            btn.style.display = 'block';
        });
    });
    
    document.addEventListener('click', function(e) {
        if (e.target.closest('.remove-question')) {
            e.target.closest('.question-item').remove();
            questionCount--;
            
            // Hide remove buttons if only one question left
            if (document.querySelectorAll('.question-item').length === 1) {
                document.querySelector('.remove-question').style.display = 'none';
            }
        }
    });
});
</script>
@endpush
