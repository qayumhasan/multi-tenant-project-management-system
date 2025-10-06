<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Gate;
use DB;
use Bouncer;

class CompnayController extends Controller
{
    /**
     * Display a listing of companies.
     */
    public function index(): JsonResponse
    {

        if (!Bouncer::can('company_view')) {
            abort(403, 'Unauthorized');
        }
        $companies = Company::with(['users', 'projects', 'tasks'])->get();
        return response()->json($companies);
    }

    /**
     * Store a newly created company.
     */
    public function store(Request $request): JsonResponse
    {
        if (!Bouncer::can('company_create')) {
            abort(403, 'Unauthorized');
        }
         DB::beginTransaction();
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'slug' => 'required|string|max:255|unique:companies,slug',
            ]);

            $company = Company::create($validated);
            $user = $request->user();
            $user->company_id = $company->id;
            $user->save();
            DB::commit();
            return response()->json([
                'message' => 'Company created successfully',
                'data' => $company
            ], 201);
        }
        catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Failed to create company',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified company.
     */
    public function show(string $id): JsonResponse
    {
        try {
            $company = Company::with(['users', 'projects', 'tasks'])->findOrFail($id);
            return response()->json($company);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Company not found',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    /**
     * Update the specified company.
     */
    public function update(Request $request, $companies): JsonResponse
    {
        try {
            $validated = $request->validate([
                'name' => 'sometimes|required|string|max:255',
                'slug' => 'sometimes|required|string|max:255|unique:companies,slug,' . $companies->id,
            ]);

            $companies->update($validated);

            return response()->json([
                'message' => 'Company updated successfully',
                'data' => $companies->fresh()
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to update company',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified company.
     */
    public function destroy(string $id): JsonResponse
    {
        try {
            $company = Company::findOrFail($id);

            $company->delete();

            return response()->json([
                'message' => 'Company deleted successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to delete company',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get users for a specific company.
     */
    public function users(string $id): JsonResponse
    {
        try {
            $company = Company::findOrFail($id);
            $users = $company->users;
            return response()->json($users);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Company not found',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    /**
     * Get projects for a specific company.
     */
    public function projects(string $id): JsonResponse
    {
        try {
            $company = Company::findOrFail($id);
            $projects = $company->projects()->with('creator')->get();
            return response()->json($projects);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Company not found',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    /**
     * Get tasks for a specific company.
     */
    public function tasks(string $id): JsonResponse
    {
        try {
            $company = Company::findOrFail($id);
            $tasks = $company->tasks()->with(['project', 'creator', 'assignedUsers'])->get();
            return response()->json($tasks);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Company not found',
                'error' => $e->getMessage()
            ], 404);
        }
    }
}
