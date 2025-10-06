<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Completed Notification</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 8px 8px 0 0;
            text-align: center;
        }
        .content {
            background: #f8f9fa;
            padding: 30px;
            border-radius: 0 0 8px 8px;
            border: 1px solid #e9ecef;
        }
        .task-card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            border-left: 4px solid #28a745;
            margin: 20px 0;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .task-title {
            font-size: 18px;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 10px;
        }
        .task-description {
            color: #6c757d;
            margin-bottom: 15px;
        }
        .task-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            font-size: 14px;
            color: #6c757d;
        }
        .meta-item {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .status-badge {
            background: #28a745;
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .completed-by {
            background: #e3f2fd;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
            border-left: 4px solid #2196f3;
        }
        .btn {
            display: inline-block;
            background: #007bff;
            color: white;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            margin: 20px 0;
        }
        .btn:hover {
            background: #0056b3;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e9ecef;
            color: #6c757d;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🎉 Task Completed!</h1>
        <p>A task you're assigned to has been completed</p>
    </div>

    <div class="content">
        <div class="task-card">
            <div class="task-title">{{ $task->title }}</div>
            <div class="task-description">{{ $task->description }}</div>

            <div class="task-meta">
                <div class="meta-item">
                    <strong>Status:</strong>
                    <span class="status-badge">Completed</span>
                </div>
                <div class="meta-item">
                    <strong>Project:</strong>
                    {{ $task->project->name ?? 'N/A' }}
                </div>
                <div class="meta-item">
                    <strong>Priority:</strong>
                    {{ ucfirst($task->priority) }}
                </div>
                <div class="meta-item">
                    <strong>Due Date:</strong>
                    {{ $task->due_date ? \Carbon\Carbon::parse($task->due_date)->format('M d, Y') : 'No due date' }}
                </div>
            </div>
        </div>

        <div class="completed-by">
            <h3>✅ Completed by {{ $completedBy->name }}</h3>
            <p><strong>Email:</strong> {{ $completedBy->email }}</p>
            <p><strong>Completed on:</strong> {{ \Carbon\Carbon::now()->format('M d, Y \a\t g:i A') }}</p>
        </div>

        <div style="text-align: center;">
            <a href="{{ $taskUrl }}" class="btn">View Task Details</a>
        </div>

        <div class="footer">
            <p>This notification was sent because you are assigned to this task.</p>
            <p>You can manage your notification preferences in your account settings.</p>
            <p><strong>{{ config('app.name') }}</strong> - Task Management System</p>
        </div>
    </div>
</body>
</html>
