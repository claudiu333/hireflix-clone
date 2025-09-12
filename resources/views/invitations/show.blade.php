@extends('layouts.app')

@section('title', 'Invitation Details')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Invitation Details</h4>
                        <div>
                            @if($invitation->isPending())
                                <span class="badge bg-warning">Pending</span>
                            @elseif($invitation->isAccepted())
                                <span class="badge bg-success">Accepted</span>
                            @elseif($invitation->isExpired())
                                <span class="badge bg-danger">Expired</span>
                            @elseif($invitation->isCancelled())
                                <span class="badge bg-secondary">Cancelled</span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Interview Details</h6>
                            <p><strong>Title:</strong> {{ $invitation->interview->title }}</p>
                            <p><strong>Description:</strong> {{ $invitation->interview->description ?: 'No description' }}</p>
                            <p><strong>Created by:</strong> {{ $invitation->interview->creator->name }}</p>
                        </div>
                        <div class="col-md-6">
                            <h6>Candidate Details</h6>
                            <p><strong>Name:</strong> {{ $invitation->candidate_name ?: 'Not provided' }}</p>
                            <p><strong>Email:</strong> {{ $invitation->candidate_email }}</p>
                        </div>
                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-md-6">
                            <h6>Invitation Details</h6>
                            <p><strong>Sent by:</strong> {{ $invitation->sender->name }}</p>
                            <p><strong>Sent on:</strong> {{ $invitation->created_at->format('M j, Y g:i A') }}</p>
                            <p><strong>Expires on:</strong> 
                                @if($invitation->expires_at)
                                    <span class="{{ $invitation->isExpired() ? 'text-danger' : '' }}">
                                        {{ $invitation->expires_at->format('M j, Y g:i A') }}
                                    </span>
                                @else
                                    <span class="text-muted">Never</span>
                                @endif
                            </p>
                        </div>
                        <div class="col-md-6">
                            @if($invitation->accepted_at)
                                <h6>Acceptance Details</h6>
                                <p><strong>Accepted on:</strong> {{ $invitation->accepted_at->format('M j, Y g:i A') }}</p>
                            @endif
                            
                            @if($invitation->message)
                                <h6>Personal Message</h6>
                                <div class="bg-light p-3 rounded">
                                    {{ $invitation->message }}
                                </div>
                            @endif
                        </div>
                    </div>

                    @if($invitation->isPending())
                        <div class="mt-4">
                            <h6>Invitation Link</h6>
                            <div class="input-group">
                                <input type="text" 
                                       class="form-control" 
                                       value="{{ $invitation->getInvitationUrl() }}" 
                                       readonly>
                                <button class="btn btn-outline-secondary" 
                                        type="button" 
                                        onclick="copyToClipboard(this.previousElementSibling)">
                                    <i class="fas fa-copy"></i>
                                </button>
                            </div>
                            <small class="text-muted">Share this link with the candidate</small>
                        </div>
                    @endif

                    <div class="mt-4 d-flex justify-content-between">
                        <a href="{{ route('invitations.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Back to Invitations
                        </a>
                        
                        <div>
                            @if($invitation->isPending())
                                <form action="{{ route('invitations.resend', $invitation) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-warning me-2">
                                        <i class="fas fa-paper-plane me-2"></i>Resend
                                    </button>
                                </form>
                                
                                <form action="{{ route('invitations.cancel', $invitation) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" 
                                            onclick="return confirm('Are you sure you want to cancel this invitation?')">
                                        <i class="fas fa-times me-2"></i>Cancel
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function copyToClipboard(element) {
    element.select();
    element.setSelectionRange(0, 99999);
    document.execCommand('copy');
    
    // Show feedback
    const button = element.nextElementSibling;
    const originalHTML = button.innerHTML;
    button.innerHTML = '<i class="fas fa-check"></i>';
    button.classList.add('btn-success');
    button.classList.remove('btn-outline-secondary');
    
    setTimeout(() => {
        button.innerHTML = originalHTML;
        button.classList.remove('btn-success');
        button.classList.add('btn-outline-secondary');
    }, 2000);
}
</script>
@endsection
