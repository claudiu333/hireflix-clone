<?php

namespace App\Policies;

use App\Models\Review;
use App\Models\User;
use App\Models\Submission;
use Illuminate\Auth\Access\Response;

class ReviewPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isReviewer();
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Review $review): bool
    {
        return $user->isAdmin() || $user->isReviewer() || $review->submission->candidate_id === $user->id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user, ?Submission $submission = null): bool
    {
        return $user->isAdmin() || $user->isReviewer();
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Review $review): bool
    {
        return $user->isAdmin() || $review->reviewer_id === $user->id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Review $review): bool
    {
        return $user->isAdmin() || $review->reviewer_id === $user->id;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Review $review): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Review $review): bool
    {
        return false;
    }
}
