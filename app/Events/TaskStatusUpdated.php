<?php

namespace App\Events;

use App\Models\Task;
use App\Models\User;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class TaskStatusUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public Task $task;
    public User $updatedBy;
    public string $oldStatus;
    public string $newStatus;
    public array $assignedUsers;

    /**
     * Create a new event instance.
     */
    public function __construct(Task $task, User $updatedBy, string $oldStatus, string $newStatus)
    {
        $this->task = $task;
        $this->updatedBy = $updatedBy;
        $this->oldStatus = $oldStatus;
        $this->newStatus = $newStatus;
        $this->assignedUsers = $task->assignedUsers()->pluck('id')->toArray();
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        $channels = [
            new Channel('tasks'),
            new Channel('project.' . $this->task->project_id),
        ];

        // Add private channels for each assigned user
        foreach ($this->assignedUsers as $userId) {
            $channels[] = new PrivateChannel('user.' . $userId);
        }

        return $channels;
    }

    /**
     * Get the data to broadcast.
     */
    public function broadcastWith(): array
    {
        return [
            'task' => [
                'id' => $this->task->id,
                'title' => $this->task->title,
                'description' => $this->task->description,
                'status' => $this->task->status,
                'priority' => $this->task->priority,
                'due_date' => $this->task->due_date,
                'updated_at' => $this->task->updated_at,
                'project_id' => $this->task->project_id,
                'project_name' => $this->task->project->name ?? null,
            ],
            'updated_by' => [
                'id' => $this->updatedBy->id,
                'name' => $this->updatedBy->name,
                'email' => $this->updatedBy->email,
            ],
            'status_change' => [
                'old_status' => $this->oldStatus,
                'new_status' => $this->newStatus,
            ],
            'assigned_users' => $this->assignedUsers,
            'timestamp' => now()->toISOString(),
            'type' => 'task_status_updated',
        ];
    }

    /**
     * The event's broadcast name.
     */
    public function broadcastAs(): string
    {
        return 'task.status.updated';
    }
}
