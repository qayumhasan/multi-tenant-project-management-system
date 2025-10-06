<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Company;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get the first company and project
        $company = Company::first();
        $project = Project::first();
        $user = User::first();

        if (!$company || !$project || !$user) {
            $this->command->info('No company, project, or user found. Please create them first.');
            return;
        }

        // Create sample tasks
        $tasks = [
            [
                'title' => 'Setup project repository',
                'description' => 'Initialize git repository and set up project structure',
                'status' => 'completed',
                'company_id' => $company->id,
                'project_id' => $project->id,
                'created_by' => $user->id,
            ],
            [
                'title' => 'Design database schema',
                'description' => 'Create database tables and relationships',
                'status' => 'in_progress',
                'company_id' => $company->id,
                'project_id' => $project->id,
                'created_by' => $user->id,
            ],
            [
                'title' => 'Implement user authentication',
                'description' => 'Create login and registration functionality',
                'status' => 'pending',
                'company_id' => $company->id,
                'project_id' => $project->id,
                'created_by' => $user->id,
            ],
            [
                'title' => 'Create API endpoints',
                'description' => 'Develop RESTful API for CRUD operations',
                'status' => 'pending',
                'company_id' => $company->id,
                'project_id' => $project->id,
                'created_by' => $user->id,
            ],
            [
                'title' => 'Write unit tests',
                'description' => 'Create comprehensive test coverage',
                'status' => 'pending',
                'company_id' => $company->id,
                'project_id' => $project->id,
                'created_by' => $user->id,
            ],
        ];

        foreach ($tasks as $taskData) {
            Task::create($taskData);
        }

        $this->command->info('Sample tasks created successfully!');
    }
}
