@extends('layouts.app')

@section('title', 'Interview Invitations')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Interview Invitations</h2>
                <a href="{{ route('interviews.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Back to Interviews
                </a>
            </div>

            @if($invitations->count() > 0)
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Interview</th>
                                        <th>Candidate</th>
                                        <th>Status</th>
                                        <th>Sent Date</th>
                                        <th>Expires</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($invitations as $invitation)
                                        <tr>
                                            <td>
                                                <a href="{{ route('interviews.show', $invitation->interview) }}" class="text-decoration-none">
                                                    {{ $invitation->interview->title }}
                                                </a>
                                            </td>
                                            <td>
                                                <div>
                                                    <strong>{{ $invitation->candidate_name ?: 'N/A' }}</strong>
                                                </div>
                                                <small class="text-muted">{{ $invitation->candidate_email }}</small>
                                            </td>
                                            <td>
                                                @if($invitation->isAccepted())
                                                    <span class="badge bg-success">Accepted</span>
                                                @elseif($invitation->isExpired())
                                                    <span class="badge bg-danger">Expired</span>
                                                @elseif($invitation->isCancelled())
                                                    <span class="badge bg-secondary">Cancelled</span>
                                                @else
                                                    <span class="badge bg-warning">Pending</span>
                                                @endif
                                            </td>
                                            <td>{{ $invitation->created_at->format('M j, Y g:i A') }}</td>
                                            <td>
                                                @if($invitation->expires_at)
                                                    <span class="{{ $invitation->isExpired() ? 'text-danger' : '' }}">
                                                        {{ $invitation->expires_at->format('M j, Y g:i A') }}
                                                    </span>
                                                @else
                                                    <span class="text-muted">Never</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <a href="{{ route('invitations.show', $invitation) }}" class="btn btn-outline-primary">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    
                                                    @if($invitation->isPending())
                                                        <form action="{{ route('invitations.resend', $invitation) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            <button type="submit" class="btn btn-outline-warning" title="Resend">
                                                                <i class="fas fa-paper-plane"></i>
                                                            </button>
                                                        </form>
                                                        
                                                        <form action="{{ route('invitations.cancel', $invitation) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-outline-danger" 
                                                                    onclick="return confirm('Are you sure you want to cancel this invitation?')" title="Cancel">
                                                                <i class="fas fa-times"></i>
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-center mt-4">
                    {{ $invitations->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-envelope fa-3x text-muted mb-3"></i>
                    <h4>No invitations sent yet</h4>
                    <p class="text-muted">Start by creating an interview and sending invitations to candidates.</p>
                    <a href="{{ route('interviews.index') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Create Interview
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
