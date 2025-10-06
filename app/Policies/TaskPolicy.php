<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class TaskPolicy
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
    public function view(User $user, Task $task): bool
    {
        // Users can view tasks they are assigned to
        return $this->userHasAccessToTask($user, $task);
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
    public function update(User $user, Task $task): bool
    {
        // Users can update tasks they are assigned to or have update permission
        return $this->userHasAccessToTask($user, $task);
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
    public function restore(User $user, Task $task): bool
    {
        return true; // All authenticated users
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Task $task): bool
    {
        return true; // All authenticated users
    }

    /**
     * Determine whether the user can manage the task.
     */
    public function manage(User $user, Task $task): bool
    {
        return true; // All authenticated users
    }

    /**
     * Determine whether the user can assign users to the task.
     */
    public function assignUsers(User $user, Task $task): bool
    {
        return true; // All authenticated users
    }

    /**
     * Check if user has access to the task
     */
    private function userHasAccessToTask(User $user, Task $task): bool
    {
        // Check if user is assigned to the task
        return $task->assignedUsers()->where('user_id', $user->id)->exists();
    }
}
