@extends('layouts.app')

@section('title', 'Send Interview Invitation')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Send Interview Invitation</h4>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <h5>{{ $interview->title }}</h5>
                        <p class="text-muted mb-0">{{ $interview->description }}</p>
                    </div>

                    <form action="{{ route('invitations.store', $interview) }}" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label for="candidate_email" class="form-label">Candidate Email <span class="text-danger">*</span></label>
                            <input type="email" 
                                   class="form-control @error('candidate_email') is-invalid @enderror" 
                                   id="candidate_email" 
                                   name="candidate_email" 
                                   value="{{ old('candidate_email') }}" 
                                   required>
                            @error('candidate_email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="candidate_name" class="form-label">Candidate Name</label>
                            <input type="text" 
                                   class="form-control @error('candidate_name') is-invalid @enderror" 
                                   id="candidate_name" 
                                   name="candidate_name" 
                                   value="{{ old('candidate_name') }}">
                            @error('candidate_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="expires_in_days" class="form-label">Invitation Expires In <span class="text-danger">*</span></label>
                            <select class="form-select @error('expires_in_days') is-invalid @enderror" 
                                    id="expires_in_days" 
                                    name="expires_in_days" 
                                    required>
                                <option value="">Select expiry period</option>
                                <option value="1" {{ old('expires_in_days') == '1' ? 'selected' : '' }}>1 day</option>
                                <option value="3" {{ old('expires_in_days') == '3' ? 'selected' : '' }}>3 days</option>
                                <option value="7" {{ old('expires_in_days') == '7' ? 'selected' : '' }}>7 days</option>
                                <option value="14" {{ old('expires_in_days') == '14' ? 'selected' : '' }}>14 days</option>
                                <option value="30" {{ old('expires_in_days') == '30' ? 'selected' : '' }}>30 days</option>
                            </select>
                            @error('expires_in_days')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="message" class="form-label">Personal Message (Optional)</label>
                            <textarea class="form-control @error('message') is-invalid @enderror" 
                                      id="message" 
                                      name="message" 
                                      rows="4" 
                                      placeholder="Add a personal message to include in the invitation email...">{{ old('message') }}</textarea>
                            @error('message')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('interviews.show', $interview) }}" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-paper-plane me-2"></i>Send Invitation
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
