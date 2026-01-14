<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ExpertiseAreaController;
use App\Http\Controllers\KnowledgeItemController;
use App\Http\Controllers\KnowledgeReviewController;

Route::apiResource('users', UserController::class);
Route::apiResource('projects', ProjectController::class);
Route::apiResource('expertise-areas', ExpertiseAreaController::class);
Route::apiResource('knowledge-items', KnowledgeItemController::class);

Route::get('/filter-options', [KnowledgeItemController::class, 'getFilterOptions']);

use App\Http\Controllers\RecommendationController;

// Route::get('/recommendations', [RecommendationController::class, 'index'])
//     ->middleware('auth:sanctum'); // or 'auth' if using session auth


// // Additional routes for pivot actions
// Route::post('users/{user}/projects', [UserController::class, 'assignProject']);
// Route::post('users/{user}/projects/multiple', [UserController::class, 'assignProjects']);

// Route::get('users/{user}/projects', [UserController::class, 'getProjects']);

// Route::post('users/{user}/expertise-areas', [UserController::class, 'assignExpertise']);
// Route::get('knowledge-items/search', [KnowledgeItemController::class, 'search']);
// Route::get('users/{user}/recommendations', [UserController::class, 'recommendations']);

// Route::post('/knowledge', [KnowledgeItemController::class, 'store']);
// Route::post('/knowledge/{item}/submit', [KnowledgeItemController::class, 'submit']);
// Route::get('/knowledge/search', [KnowledgeItemController::class, 'search']);

// Route::get('/reviews/pending', [KnowledgeReviewController::class, 'pending']);
// Route::post('/reviews/{item}/approve', [KnowledgeReviewController::class, 'approve']);
// Route::post('/reviews/{item}/reject', [KnowledgeReviewController::class, 'reject']);

// Route::post('/users/{user}/projects', [ProjectController::class, 'assignProject']);
// Route::get('/users/{user}/projects', [ProjectController::class, 'userProjects']);

