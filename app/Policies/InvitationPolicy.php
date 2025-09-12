<?php

namespace App\Policies;

use App\Models\Invitation;
use App\Models\Interview;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class InvitationPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
        return $user->isAdmin() || $user->isReviewer();
    }

    public function view(User $user, Invitation $invitation)
    {
        return $user->isAdmin() || 
               $user->isReviewer() || 
               $invitation->sent_by === $user->id ||
               $invitation->candidate_email === $user->email;
    }

    public function create(User $user, ?Interview $interview = null)
    {
        return $user->isAdmin() || $user->isReviewer();
    }

    public function update(User $user, Invitation $invitation)
    {
        return $user->isAdmin() || $invitation->sent_by === $user->id;
    }

    public function delete(User $user, Invitation $invitation)
    {
        return $user->isAdmin() || $invitation->sent_by === $user->id;
    }
}