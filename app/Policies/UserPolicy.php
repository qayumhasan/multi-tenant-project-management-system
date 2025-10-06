<?php

namespace App\Policies;

use App\Models\User;
use App\Constants\Roles;
use Illuminate\Auth\Access\Response;

class UserPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true; // All authenticated users
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, User $model): bool
    {
        // Users can view their own profile or if they have read permission
        return $user->id === $model->id || $user->can(Permissions::READ_USER);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->isSuperAdmin(); // Only super admin can create
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, User $model): bool
    {
        // Users can update their own profile or if they have update permission
        return $user->id === $model->id || $user->can(Permissions::UPDATE_USER);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, User $model): bool
    {
        // Users cannot delete themselves
        if ($user->id === $model->id) {
            return false;
        }

        return true; // All authenticated users
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, User $model): bool
    {
        return true; // All authenticated users
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, User $model): bool
    {
        return true; // All authenticated users
    }

    /**
     * Determine whether the user can manage the user.
     */
    public function manage(User $user, User $model): bool
    {
        return true; // All authenticated users
    }

    /**
     * Determine whether the user can assign roles.
     */
    public function assignRoles(User $user, User $model): bool
    {
        return true; // All authenticated users
    }

    /**
     * Determine whether the user can view user roles.
     */
    public function viewRoles(User $user, User $model): bool
    {
        return true; // All authenticated users
    }

    /**
     * Determine whether the user can view user permissions.
     */
    public function viewPermissions(User $user, User $model): bool
    {
        return true; // All authenticated users
    }
}
