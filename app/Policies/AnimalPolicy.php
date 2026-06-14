<?php

namespace App\Policies;

use App\Models\Animal;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class AnimalPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(?User $user): bool
    {
        // Everyone can view animals list
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(?User $user, Animal $animal): bool
    {
        // Everyone can view an animal
        return true;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        // Admins can create animals
        return $user->is_admin;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Animal $animal): bool
    {
        // Admin can update any animal
        if ($user->is_admin) {
            return true;
        }

        // Owner can update their own animal (for lost/found reports)
        return $user->id === $animal->user_id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Animal $animal): bool
    {
        // Only admin can delete animals
        return $user->is_admin;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Animal $animal): bool
    {
        return $user->is_admin;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Animal $animal): bool
    {
        return $user->is_admin;
    }

    /**
     * Determine whether the user can upload photos for the animal.
     */
    public function uploadPhoto(User $user, Animal $animal): bool
    {
        if ($user->is_admin) {
            return true;
        }
        return $user->id === $animal->user_id;
    }
}
