<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Events\TaskCompleted;
use App\Events\TaskStatusUpdated;
use App\Jobs\SendTaskCompletionNotification;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use DB;
use Bouncer;

class TaskController extends Controller
{
    /**
     * Display a listing of tasks.
     */
    public function index(): JsonResponse
    {
        if (!Bouncer::can('task_view')) {
            abort(403, 'Unauthorized');
        }
        $user = auth()->user();
        $tasks = Task::with(['company', 'project', 'creator', 'assignedUsers'])->get();
        return response()->json($tasks);
    }

    /**
     * Store a newly created task.
     */
    public function store(Request $request): JsonResponse
    {
        if (!Bouncer::can('task_create')) {
            abort(403, 'Unauthorized');
        }
        DB::beginTransaction();
        try {
            $user = auth()->user();

            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'nullable|string|max:1000',
                'status' => 'nullable|in:pending,in_progress,completed',
                'project_id' => 'required|exists:projects,id',
                'company_id' => 'required|exists:companies,id',
                'assigned_users' => 'nullable|array',
                'assigned_users.*' => 'exists:users,id',
            ]);



            $task = new Task();
            $task->company_id = $validated['company_id'];
            $task->project_id = $validated['project_id'];
            $task->title = $validated['title'];
            $task->description = $validated['description'] ?? null;
            $task->status = $validated['status'] ?? 'pending';
            $task->created_by = $user->id;
            $task->save();
            $task->assignedUsers()->sync($validated['assigned_users'] ?? []);
            DB::commit();
            return response()->json([
                'message' => 'Task created successfully',
                'data' => $task->load(['company', 'project', 'creator', 'assignedUsers'])
            ], 201);

        } catch (ValidationException $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Failed to create task',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified task.
     */
    public function show(string $id): JsonResponse
    {
        if (!Bouncer::can('task_view')) {
            abort(403, 'Unauthorized');
        }
        try {
            $task = Task::with(['company', 'project', 'creator', 'assignedUsers'])->findOrFail($id);
            return response()->json($task);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Task not found',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    /**
     * Update the specified task.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        if (!Bouncer::can('task_edit')) {
            abort(403, 'Unauthorized');
        }
        try {
            // First check if task exists
            $task = Task::find($id);
            if (!$task) {
                return response()->json([
                    'message' => 'Task not found',
                    'error' => "Task with ID {$id} does not exist"
                ], 404);
            }

            $user = auth()->user();
            $oldStatus = $task->status;
            DB::beginTransaction();
            $validated = $request->validate([
                'company_id' => 'sometimes|required|exists:companies,id',
                'project_id' => 'sometimes|required|exists:projects,id',
                'title' => 'sometimes|required|string|max:255',
                'description' => 'nullable|string|max:1000',
                'status' => 'sometimes|in:pending,in_progress,completed',
                'created_by' => 'sometimes|required|exists:users,id',
                'assigned_users' => 'nullable|array',
                'assigned_users.*' => 'exists:users,id',
            ]);

            $task->update($validated);

            $task->assignedUsers()->sync($validated['assigned_users'] ?? []);
            DB::commit();
            $newStatus = $task->fresh()->status;

            if ($oldStatus !== $newStatus) {
                broadcast(new TaskStatusUpdated($task, $user, $oldStatus, $newStatus));
                if ($newStatus === 'completed') {
                    $task->completed_at = now();
                    $task->save();
                    SendTaskCompletionNotification::dispatch($task, $user);
                    broadcast(new TaskCompleted($task, $user));
                }
            }

            return response()->json([
                'message' => 'Task updated successfully',
                'data' => $task->fresh(['company', 'project', 'creator', 'assignedUsers'])
            ]);

        } catch (ValidationException $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Failed to update task',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified task.
     */
    public function destroy(string $id): JsonResponse
    {
        if (!Bouncer::can('task_delete')) {
            abort(403, 'Unauthorized');
        }
        try {
            $task = Task::find($id);
            if (!$task) {
                return response()->json([
                    'message' => 'Task not found',
                    'error' => "Task with ID {$id} does not exist"
                ], 404);
            }
            $task->delete();
            return response()->json([
                'message' => 'Task deleted successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to delete task',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get tasks for a specific project.
     */
    public function projectTasks(string $projectId): JsonResponse
    {
        try {
            $tasks = Task::with(['creator', 'assignedUsers'])
                ->where('project_id', $projectId)
                ->get();

            return response()->json($tasks);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to fetch project tasks',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get tasks for a specific company.
     */
    public function companyTasks(string $companyId): JsonResponse
    {
        try {
            $tasks = Task::with(['project', 'creator', 'assignedUsers'])
                ->where('company_id', $companyId)
                ->get();

            return response()->json($tasks);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to fetch company tasks',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get tasks assigned to a specific user.
     */
    public function userTasks(string $userId): JsonResponse
    {
        try {
            $tasks = Task::with(['company', 'project', 'creator'])
                ->whereHas('assignedUsers', function($query) use ($userId) {
                    $query->where('user_id', $userId);
                })
                ->get();

            return response()->json($tasks);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to fetch user tasks',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Assign users to a task.
     */
    public function assignUsers(Request $request, string $id): JsonResponse
    {
        try {
            $task = Task::findOrFail($id);

            $validated = $request->validate([
                'user_ids' => 'required|array',
                'user_ids.*' => 'exists:users,id',
            ]);
            $user = auth()->user();
            if (!$user->isSuperAdmin() && $task->company_id !== $user->company_id) {
                return response()->json([
                    'message' => 'Access denied. You can only assign users to tasks in your company.'
                ], 403);
            }

            $syncData = [];
            foreach ($validated['user_ids'] as $userId) {
                $syncData[$userId] = ['assigned_at' => now()];
            }
            $task->assignedUsers()->sync($syncData);

            return response()->json([
                'message' => 'Users assigned to task successfully',
                'data' => $task->load(['company', 'project', 'creator', 'assignedUsers'])
            ]);

        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to assign users to task',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove users from a task.
     */
    public function removeUsers(Request $request, string $id): JsonResponse
    {
        try {
            $task = Task::findOrFail($id);

            $validated = $request->validate([
                'user_ids' => 'required|array',
                'user_ids.*' => 'exists:users,id',
            ]);
            $user = auth()->user();
            if (!$user->isSuperAdmin() && $task->company_id !== $user->company_id) {
                return response()->json([
                    'message' => 'Access denied. You can only remove users from tasks in your company.'
                ], 403);
            }

            $task->assignedUsers()->detach($validated['user_ids']);

            return response()->json([
                'message' => 'Users removed from task successfully',
                'data' => $task->load(['company', 'project', 'creator', 'assignedUsers'])
            ]);

        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to remove users from task',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Complete a task.
     */
    public function complete(string $id): JsonResponse
    {
        try {
            $task = Task::findOrFail($id);
            $user = auth()->user();
            $oldStatus = $task->status;
            if (!$user->isSuperAdmin() && $task->company_id !== $user->company_id) {
                return response()->json([
                    'message' => 'Access denied. You can only complete tasks in your company.'
                ], 403);
            }
            $task->status = 'completed';
            $task->save();
            broadcast(new TaskStatusUpdated($task, $user, $oldStatus, 'completed'));
            SendTaskCompletionNotification::dispatch($task, $user);
            broadcast(new TaskCompleted($task, $user));
            return response()->json([
                'message' => 'Task completed successfully',
                'data' => $task->fresh(['company', 'project', 'creator', 'assignedUsers'])
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to complete task',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Reopen a completed task.
     */
    public function reopen(string $id): JsonResponse
    {
        try {
            $task = Task::findOrFail($id);
            $user = auth()->user();
            $oldStatus = $task->status;
            if (!$user->isSuperAdmin() && $task->company_id !== $user->company_id) {
                return response()->json([
                    'message' => 'Access denied. You can only reopen tasks in your company.'
                ], 403);
            }
            $task->status = 'pending';
            $task->completed_at = null;
            $task->save();
            broadcast(new TaskStatusUpdated($task, $user, $oldStatus, 'pending'));
            return response()->json([
                'message' => 'Task reopened successfully',
                'data' => $task->fresh(['company', 'project', 'creator', 'assignedUsers'])
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to reopen task',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
