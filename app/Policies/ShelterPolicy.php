<?php

namespace App\Policies;

use App\Models\Shelter;
use App\Models\User;

class ShelterPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(?User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(?User $user, Shelter $shelter): bool
    {
        return true;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        // Only admins can create shelters
        return $user->is_admin;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Shelter $shelter): bool
    {
        // Admin can update any shelter
        if ($user->is_admin) {
            return true;
        }

        // Owner can update their own shelter
        return $user->id === $shelter->user_id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Shelter $shelter): bool
    {
        // Only admin can delete shelters
        return $user->is_admin;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Shelter $shelter): bool
    {
        return $user->is_admin;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Shelter $shelter): bool
    {
        return $user->is_admin;
    }
}
