<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\KnowledgeItemController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RecommendationController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\RegionOfficeController;
use App\Http\Controllers\KnowledgeItemWorkflowController;



Route::get('/', fn() => view('auth.login'));

Route::get('/dashboard', fn() => view('dashboard'))
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Profile routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// for Gov Council Members only
Route::middleware(['auth', 'auditor'])->group(function () {
    Route::get('knowledge-items/audit_logs', [KnowledgeItemController::class, 'audit_logs'])
        ->name('knowledge-items.audit_logs');
});

// Knowledge Item routes (CRUD + actions)
Route::middleware(['auth'])->group(function () {

    // ============================================
    // API Routes (for AJAX calls)
    // ============================================
    Route::prefix('api')->group(function () {
        Route::get('/knowledge-items', [KnowledgeItemController::class, 'index']);
        Route::get('/filter-options', [KnowledgeItemController::class, 'getFilterOptions']);
        Route::delete('/knowledge-items/{id}', [KnowledgeItemController::class, 'destroy']);
    });


    // Blade page for list
    Route::get('knowledge-items/list', [KnowledgeItemController::class, 'indexView'])
        ->name('knowledge-items.indexView');

    // Resource routes (CRUD)
    Route::resource('knowledge-items', KnowledgeItemController::class);

    // Additional actions
    Route::post('knowledge-items/{knowledgeItem}/submit', [KnowledgeItemController::class, 'submit'])
        ->name('knowledge-items.submit');

    // Route::post('knowledge-items/{knowledgeItem}/approve', [KnowledgeItemController::class, 'approve'])
    //     ->name('knowledge-items.approve');

    // Route::post('knowledge-items/{knowledgeItem}/reject', [KnowledgeItemController::class, 'reject'])
    //     ->name('knowledge-items.reject');

    //updated
    Route::post(
        '/knowledge-items/{knowledgeItem}/approve',
        [KnowledgeItemWorkflowController::class, 'publish']
    )->name('knowledge-items.approve');


    Route::post(
        '/knowledge-items/{knowledgeItem}/reject',
        [KnowledgeItemWorkflowController::class, 'reject']
    )->name('knowledge-items.reject');


    Route::post('knowledge-items/{knowledgeItem}/restore', [KnowledgeItemController::class, 'restore'])
        ->name('knowledge-items.restore');

    // Single knowledge item view (new route for recommendations)
    Route::get('/knowledge/{knowledgeItem}', [KnowledgeItemController::class, 'show'])
        ->name('knowledge.show');

    // Submit feedback
    Route::post('/knowledge/{knowledgeItem}/feedback', [KnowledgeItemController::class, 'submitFeedback'])
        ->name('knowledge.feedback');
});
//for COnsultants only
Route::middleware(['auth', 'consultant'])->group(function () {
    Route::get('knowledge-items/create', [KnowledgeItemController::class, 'create'])
        ->name('knowledge-items.create');

    Route::post('knowledge-items', [KnowledgeItemController::class, 'store'])
        ->name('knowledge-items.store');

    Route::get('/{knowledgeItem}/edit', [KnowledgeItemController::class, 'edit'])->name('edit');

    Route::put(
        '/knowledge-items/{knowledgeItem}',
        [KnowledgeItemController::class, 'update']
    )->name('knowledge-items.update');


    // New Version
    Route::post('/knowledge-items/{knowledgeItem}/new-version', [KnowledgeItemWorkflowController::class, 'newVersion'])
        ->name('knowledge-items.new-version');


    // View all versions of an item
    Route::get('/knowledge-items/{knowledgeItem}/versions', [KnowledgeItemWorkflowController::class, 'versions'])
        ->name('knowledge-items.versions');
});


Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::get('/users/{user}', [UserController::class, 'show'])
        ->name('users.show');

    Route::patch('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
});




Route::middleware(['auth', 'admin'])->group(function () {

    // Projects
    Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
    Route::get('/projects/create', [ProjectController::class, 'create'])->name('projects.create');
    Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');
    Route::get('/projects/{project}/edit', [ProjectController::class, 'edit'])->name('projects.edit');
    Route::put('/projects/{project}', [ProjectController::class, 'update'])->name('projects.update');

    // Regions (RegionOffice)
    Route::get('/regions', [RegionOfficeController::class, 'index'])->name('regions.index');
    Route::get('/regions/create', [RegionOfficeController::class, 'create'])->name('regions.create');
    Route::post('/regions', [RegionOfficeController::class, 'store'])->name('regions.store');
    Route::get('/regions/{regionOffice}/edit', [RegionOfficeController::class, 'edit'])->name('regions.edit');
    Route::put('/regions/{regionOffice}', [RegionOfficeController::class, 'update'])->name('regions.update');
});


// Route::middleware('auth:sanctum')->get(
//     '/recommendations',
//     [RecommendationController::class, 'index']
// );
// routes/api.php


// routes/web.php
Route::get('/recommendations', [RecommendationController::class, 'index'])
    ->middleware('auth');
Route::post('/recommendations/{id}/feedback', [RecommendationController::class, 'feedback'])
    ->name('recommendations.feedback')
    ->middleware('auth'); //



require __DIR__ . '/auth.php';
