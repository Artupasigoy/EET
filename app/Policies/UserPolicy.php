<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->isSuperuser() || $user->isAdmin();
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, User $model): bool
    {
        return $user->isSuperuser() || $user->isAdmin();
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->isSuperuser() || $user->isAdmin();
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, User $model): bool
    {
        // Superuser can update anyone
        if ($user->isSuperuser()) {
            return true;
        }

        // Admin can only update Users (not Admins or Superusers)
        if ($user->isAdmin()) {
            return $model->isUser();
        }

        // Users can potentially update themselves, but for now we restrict to admin/superuser
        // If we want users to update their own profile, we'd add: || $user->id === $model->id
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, User $model): bool
    {
        // Cannot delete self
        if ($user->id == $model->id) {
            return false;
        }

        // Superuser can delete anyone (except last superuser, handled in controller usually, 
        // but policy focuses on permission)
        if ($user->isSuperuser()) {
            return true;
        }

        // Admin can only delete Users
        if ($user->isAdmin()) {
            return $model->isUser();
        }

        return false;
    }
}
