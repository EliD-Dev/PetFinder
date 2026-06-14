<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class UserPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        // Only admins can view user list
        return $user->is_admin;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, User $model): bool
    {
        // Admin can view any user
        if ($user->is_admin) {
            return true;
        }

        // User can view themselves
        return $user->id === $model->id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->is_admin;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, User $model): bool
    {
        // Admin can update any user
        if ($user->is_admin) {
            return true;
        }

        // User can update themselves
        return $user->id === $model->id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, User $model): bool
    {
        // Only admin can delete
        // Cannot delete yourself
        return $user->is_admin && $user->id !== $model->id;
    }

    /**
     * Determine whether the user can manage the user's admin status.
     */
    public function manageAdmin(User $user, User $model): bool
    {
        // Only admin can change admin status
        // Cannot remove own admin status
        return $user->is_admin && $user->id !== $model->id;
    }

    /**
     * Determine whether the user can upload avatar.
     */
    public function uploadAvatar(User $user, User $model): bool
    {
        if ($user->is_admin) {
            return true;
        }
        return $user->id === $model->id;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, User $model): bool
    {
        return $user->is_admin;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, User $model): bool
    {
        return $user->is_admin && $user->id !== $model->id;
    }
}
