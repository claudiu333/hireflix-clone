<?php

namespace App\Policies;

use App\Models\Interview;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class InterviewPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isReviewer();
    }

    /**
     * Determine whether the user can view public interviews (for guests).
     */
    public function viewPublic(?User $user, Interview $interview): bool
    {
        return $interview->isPublic();
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Interview $interview): bool
    {
        if ($user->isAdmin() || $user->isReviewer()) {
            return true; // admins/reviewers can view any interview
        }

        // candidates can view public interviews or interviews they're invited to
        if ($interview->isPublic()) {
            return true;
        }

        // Check if user has an invitation for this interview
        $hasInvitation = \App\Models\Invitation::where('interview_id', $interview->id)
            ->where('candidate_email', $user->email)
            ->whereIn('status', ['pending', 'accepted'])
            ->exists();

        return $hasInvitation;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isReviewer();
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Interview $interview): bool
    {
        return $user->isAdmin() || ($user->isReviewer() && $interview->created_by === $user->id);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Interview $interview): bool
    {
        return $user->isAdmin() || ($user->isReviewer() && $interview->created_by === $user->id);
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Interview $interview): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Interview $interview): bool
    {
        return false;
    }
}
