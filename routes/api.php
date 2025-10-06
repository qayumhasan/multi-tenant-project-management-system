<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CompnayController;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\TaskController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\RoleController as ApiRoleController;
use App\Http\Controllers\RoleController;

// Authentication routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/refresh', [AuthController::class, 'refresh']);

    // Company CRUD routes
    Route::apiResource('companies', CompnayController::class);

    // Additional company routes
    Route::get('companies/{id}/users', [CompnayController::class, 'users']);
    Route::get('companies/{id}/projects', [CompnayController::class, 'projects']);
    Route::get('companies/{id}/tasks', [CompnayController::class, 'tasks']);

    // Project CRUD routes
    Route::apiResource('projects', ProjectController::class);
    Route::apiResource('roles', ApiRoleController::class);

    // Additional project routes
    Route::get('companies/{companyId}/projects', [ProjectController::class, 'companyProjects']);
    Route::get('users/{userId}/projects', [ProjectController::class, 'userProjects']);

    // Task CRUD routes
    Route::apiResource('tasks', TaskController::class);

    // Additional task routes
    Route::get('projects/{projectId}/tasks', [TaskController::class, 'projectTasks']);
    Route::get('companies/{companyId}/tasks', [TaskController::class, 'companyTasks']);
    Route::get('users/{userId}/tasks', [TaskController::class, 'userTasks']);
    Route::post('tasks/{id}/assign-users', [TaskController::class, 'assignUsers']);
    Route::post('tasks/{id}/remove-users', [TaskController::class, 'removeUsers']);
    Route::post('tasks/{id}/complete', [TaskController::class, 'complete']);
    Route::post('tasks/{id}/reopen', [TaskController::class, 'reopen']);

    // User CRUD routes
    Route::apiResource('users', UserController::class);

    // Additional user routes
    Route::get('companies/{companyId}/users', [UserController::class, 'companyUsers']);
    Route::get('permissions', [\App\Http\Controllers\Api\RoleController::class, 'permissions']);


    // Scraped Data routes
    Route::apiResource('scraped-data', \App\Http\Controllers\Api\ScrapedDataController::class);
    Route::post('scraped-data/start-scraping', [\App\Http\Controllers\Api\ScrapedDataController::class, 'startScraping']);
    Route::get('scraped-data/statistics', [\App\Http\Controllers\Api\ScrapedDataController::class, 'statistics']);
    Route::get('scraped-data/sources', [\App\Http\Controllers\Api\ScrapedDataController::class, 'sources']);
    Route::post('scraped-data/{id}/archive', [\App\Http\Controllers\Api\ScrapedDataController::class, 'archive']);
});
