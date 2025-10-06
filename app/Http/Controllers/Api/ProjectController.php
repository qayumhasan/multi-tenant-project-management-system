<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use Bouncer;

class ProjectController extends Controller
{
    /**
     * Display a listing of projects.
     */
    public function index(): JsonResponse
    {
        if (!Bouncer::can('project_view')) {
            abort(403, 'Unauthorized');
        }
        $projects = Project::with(['company', 'creator', 'tasks'])->get();
        return response()->json($projects);
    }

    /**
     * Store a newly created project.
     */
    public function store(Request $request): JsonResponse
    {
        if (!Bouncer::can('project_create')) {
            abort(403, 'Unauthorized');
        }
        try {
            $validated = $request->validate([
                'company_id' => 'required|exists:companies,id',
                'name' => 'required|string|max:255',
                'description' => 'nullable|string|max:1000',
            ]);

            $project = new Project();
            $project->name = $validated['name'];
            $project->description = $validated['description'];
            $project->company_id = auth()->user()->company_id;
            $project->created_by = auth()->user()->id;
            $project->save();

            return response()->json([
                'message' => 'Project created successfully',
                'data' => $project->load(['company', 'creator'])
            ], 201);

        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to create project',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified project.
     */
    public function show(string $id): JsonResponse
    {

        try {
            $project = Project::with(['company', 'creator', 'tasks'])->findOrFail($id);
            return response()->json($project);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Project not found',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    /**
     * Update the specified project.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        if (!Bouncer::can('project_edit')) {
            abort(403, 'Unauthorized');
        }
        try {
            $project = Project::findOrFail($id);

            $validated = $request->validate([
                'company_id' => 'sometimes|required|exists:companies,id',
                'name' => 'sometimes|required|string|max:255',
                'description' => 'nullable|string|max:1000',
                'created_by' => 'sometimes|required|exists:users,id',
            ]);

            $project->update($validated);

            return response()->json([
                'message' => 'Project updated successfully',
                'data' => $project->fresh(['company', 'creator', 'tasks'])
            ]);

        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to update project',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified project.
     */
    public function destroy(string $id): JsonResponse
    {
        if (!Bouncer::can('project_delete')) {
            abort(403, 'Unauthorized');
        }
        try {
            $project = Project::findOrFail($id);
            $project->delete();

            return response()->json([
                'message' => 'Project deleted successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to delete project',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get projects for a specific company.
     */
    public function companyProjects(string $companyId): JsonResponse
    {
        try {
            $projects = Project::with(['creator', 'tasks'])
                ->where('company_id', $companyId)
                ->get();

            return response()->json($projects);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to fetch company projects',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get projects created by a specific user.
     */
    public function userProjects(string $userId): JsonResponse
    {
        try {
            $projects = Project::with(['company', 'tasks'])
                ->where('created_by', $userId)
                ->get();

            return response()->json($projects);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to fetch user projects',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
