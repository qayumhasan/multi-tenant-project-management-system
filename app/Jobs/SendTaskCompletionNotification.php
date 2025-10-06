<?php

namespace App\Jobs;

use App\Models\Task;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class SendTaskCompletionNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public Task $task;
    public User $completedBy;

    /**
     * The number of times the job may be attempted.
     *
     * @var int
     */
    public int $tries = 3;

    /**
     * The number of seconds to wait before retrying the job.
     *
     * @var int
     */
    public int $backoff = 5;

    /**
     * Create a new job instance.
     */
    public function __construct(Task $task, User $completedBy)
    {
        $this->task = $task;
        $this->completedBy = $completedBy;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            // Get all users assigned to this task
            $assignedUsers = $this->task->assignedUsers()->get();

            if ($assignedUsers->isEmpty()) {
                Log::info("No assigned users found for task {$this->task->id}");
                return;
            }

            // Send email to each assigned user
            foreach ($assignedUsers as $user) {
                // Skip sending email to the user who completed the task
                if ($user->id === $this->completedBy->id) {
                    continue;
                }

                try {
                    Mail::to($user->email)->send(new \App\Mail\TaskCompletedMail(
                        $this->task,
                        $this->completedBy,
                        $user
                    ));

                    Log::info("Task completion notification sent to user {$user->id} for task {$this->task->id}");
                } catch (\Exception $e) {
                    Log::error("Failed to send task completion notification to user {$user->id}: " . $e->getMessage());
                }
            }

            Log::info("Task completion notifications sent for task {$this->task->id}");
        } catch (\Exception $e) {
            Log::error("Failed to send task completion notifications for task {$this->task->id}: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error("Task completion notification job failed for task {$this->task->id}: " . $exception->getMessage());
    }
}
