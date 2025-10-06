<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Bouncer;
use Silber\Bouncer\Database\Ability;

class UserController extends Controller
{

    /**
     * Display a listing of the users.
     */
    public function index()
    {
        try {
            $user = auth('sanctum')->user();

            if ($user->isSuperAdmin()) {
                // Super admin can see all users
                $users = User::with(['company', 'createdProjects', 'createdTasks', 'assignedTasks'])->get();
            } else {
                // Regular users can only see users from their own company
                $users = User::with(['company', 'createdProjects', 'createdTasks', 'assignedTasks'])
                    ->where('company_id', auth('sanctum')->user()->company_id)
                    ->get();
            }

            return response()->json($users);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to fetch users',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created user in storage.
     */
    public function store(Request $request)
    {
        $currentUser = auth('sanctum')->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'role' => 'required|string|max:255',
        ]);

        try {
            $user = new User();
            $user->name = $validated['name'];
            $user->email = $validated['email'];
            $user->password = bcrypt($validated['password']);
            $user->company_id = $currentUser->company_id;
            $user->role = 'user'; // Default role for new users
            $user->save();

            // Load relationships
            $user->load(['company', 'createdProjects', 'createdTasks', 'assignedTasks']);
            Bouncer::sync($user)->roles($validated['role']);

            return response()->json([
                'message' => 'User created successfully',
                'data' => $user
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to create user',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified user.
     */
    public function show($id)
    {
        try {
            $currentUser = auth('sanctum')->user();
            $user = User::with(['company', 'createdProjects', 'createdTasks', 'assignedTasks'])->findOrFail($id);

            // Check if current user can view this user
            if (!$currentUser->isSuperAdmin() && $user->company_id !== $currentUser->company_id) {
                return response()->json([
                    'message' => 'You can only view users from your own company',
                    'error' => 'Unauthorized'
                ], 403);
            }

            return response()->json($user);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'User not found',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    /**
     * Update the specified user in storage.
     */
    public function update(Request $request, $id)
    {
        $currentUser = auth('sanctum')->user();

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|unique:users,email,' . $id,
            'password' => 'sometimes|required|string|min:6|confirmed',
            'company_id' => 'sometimes|required|exists:companies,id'
        ]);

        try {
            $user = User::findOrFail($id);

            // Check if current user can update this user
            if (!$currentUser->isSuperAdmin() && $user->company_id !== $currentUser->company_id) {
                return response()->json([
                    'message' => 'You can only update users from your own company',
                    'error' => 'Unauthorized'
                ], 403);
            }

            // Check if trying to change company (only super admin can do this)
            if (isset($validated['company_id']) && !$currentUser->isSuperAdmin()) {
                if ($validated['company_id'] !== $currentUser->company_id) {
                    return response()->json([
                        'message' => 'You can only assign users to your own company',
                        'error' => 'Unauthorized'
                    ], 403);
                }
            }

            if (isset($validated['name'])) {
                $user->name = $validated['name'];
            }
            if (isset($validated['email'])) {
                $user->email = $validated['email'];
            }
            if (isset($validated['password'])) {
                $user->password = bcrypt($validated['password']);
            }
            if (isset($validated['company_id'])) {
                $user->company_id = $validated['company_id'];
            }

            $user->save();

            // Load relationships
            $user->load(['company', 'createdProjects', 'createdTasks', 'assignedTasks']);

            return response()->json([
                'message' => 'User updated successfully',
                'data' => $user
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to update user',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified user from storage.
     */
    public function destroy($id)
    {
        try {
            $currentUser = auth('sanctum')->user();
            $user = User::findOrFail($id);

            // Check if current user can delete this user
            if (!$currentUser->isSuperAdmin() && $user->company_id !== $currentUser->company_id) {
                return response()->json([
                    'message' => 'You can only delete users from your own company',
                    'error' => 'Unauthorized'
                ], 403);
            }

            // Prevent users from deleting themselves
            if ($currentUser->id === $user->id) {
                return response()->json([
                    'message' => 'You cannot delete your own account',
                    'error' => 'Unauthorized'
                ], 403);
            }

            $user->delete();

            return response()->json([
                'message' => 'User deleted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to delete user',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get users for a specific company
     */
    public function companyUsers($companyId)
    {
        try {
            $currentUser = auth('sanctum')->user();

            // Check if current user can view users from this company
            if (!$currentUser->isSuperAdmin() && $companyId != $currentUser->company_id) {
                return response()->json([
                    'message' => 'You can only view users from your own company',
                    'error' => 'Unauthorized'
                ], 403);
            }

            $users = User::with(['company', 'createdProjects', 'createdTasks', 'assignedTasks'])
                ->where('company_id', $companyId)
                ->get();
            return response()->json($users);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to fetch company users',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function permissions()
    {
        return response()->json(Ability::all());
    }
}
