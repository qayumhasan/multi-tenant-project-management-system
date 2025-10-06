<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ProjectPolicy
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
    public function view(User $user, Project $project): bool
    {
        // Users can view projects they have access to
        return $this->userHasAccessToProject($user, $project);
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
    public function update(User $user, Project $project): bool
    {
        return $this->userHasAccessToProject($user, $project);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, $model): bool
    {
        return $user->isSuperAdmin(); // Only super admin can delete
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Project $project): bool
    {
        return true; // All authenticated users
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Project $project): bool
    {
        return true; // All authenticated users
    }

    /**
     * Determine whether the user can manage the project.
     */
    public function manage(User $user, Project $project): bool
    {
        return true; // All authenticated users
    }

    /**
     * Check if user has access to the project
     */
    private function userHasAccessToProject(User $user, Project $project): bool
    {
        // Check if user is part of the same company as the project
        return $user->company_id === $project->company_id;
    }
}
