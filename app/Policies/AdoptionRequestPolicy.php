<?php

namespace App\Policies;

use App\Models\AdoptionRequest;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class AdoptionRequestPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        // Admins can view all requests
        if ($user->is_admin) {
            return true;
        }

        // Users can view their own requests
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, AdoptionRequest $adoptionRequest): bool
    {
        // Admin can view any request
        if ($user->is_admin) {
            return true;
        }

        // User can view their own request
        if ($user->id === $adoptionRequest->user_id) {
            return true;
        }

        // Animal owner can view requests for their animals
        if ($adoptionRequest->animal && $adoptionRequest->animal->user_id === $user->id) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        // Any authenticated user can create an adoption request
        return true;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, AdoptionRequest $adoptionRequest): bool
    {
        // Only admins can update (approve/reject)
        return $user->is_admin;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, AdoptionRequest $adoptionRequest): bool
    {
        // Admin can delete
        if ($user->is_admin) {
            return true;
        }

        // User can cancel their own pending request
        return $user->id === $adoptionRequest->user_id && $adoptionRequest->status === 'pending';
    }

    /**
     * Determine whether the user can approve the request.
     */
    public function approve(User $user, AdoptionRequest $adoptionRequest): bool
    {
        if ($adoptionRequest->status !== 'pending') {
            return false;
        }

        // Admin can approve
        if ($user->is_admin) {
            return true;
        }

        // Animal owner can approve
        return $adoptionRequest->animal && $adoptionRequest->animal->user_id === $user->id;
    }

    /**
     * Determine whether the user can reject the request.
     */
    public function reject(User $user, AdoptionRequest $adoptionRequest): bool
    {
        if ($adoptionRequest->status !== 'pending') {
            return false;
        }

        // Admin can reject
        if ($user->is_admin) {
            return true;
        }

        // Animal owner can reject
        return $adoptionRequest->animal && $adoptionRequest->animal->user_id === $user->id;
    }

    /**
     * Determine whether the user can cancel the request.
     */
    public function cancel(User $user, AdoptionRequest $adoptionRequest): bool
    {
        // User can cancel their own pending request
        return $user->id === $adoptionRequest->user_id && $adoptionRequest->status === 'pending';
    }

    /**
     * Determine whether the user can approve/reject the request (legacy).
     */
    public function review(User $user, AdoptionRequest $adoptionRequest): bool
    {
        return $user->is_admin;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, AdoptionRequest $adoptionRequest): bool
    {
        return $user->is_admin;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, AdoptionRequest $adoptionRequest): bool
    {
        return $user->is_admin;
    }
}
