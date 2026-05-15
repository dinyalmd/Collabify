<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\PortfolioController;

// Routes publiques (sans token)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

// Routes protégées (avec token obligatoire)
Route::middleware(['auth:sanctum', 'admin'])->group(function () {
    Route::get('/admin/users',                    [AdminController::class, 'users']);
    Route::delete('/admin/users/{user}',          [AdminController::class, 'deleteUser']);
    Route::get('/admin/projects',                 [AdminController::class, 'projects']);
    Route::delete('/admin/projects/{project}',    [AdminController::class, 'deleteProject']);
});
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/projects',              [ProjectController::class, 'index']);
    Route::post('/projects',             [ProjectController::class, 'store']);
    Route::get('/projects/{project}',    [ProjectController::class, 'show']);
    Route::put('/projects/{project}',    [ProjectController::class, 'update']);
    Route::delete('/projects/{project}', [ProjectController::class, 'destroy']);
    Route::post('/applications',               [ApplicationController::class, 'store']);
    Route::put('/applications/{application}/accept', [ApplicationController::class, 'accept']);
    Route::put('/applications/{application}/refuse', [ApplicationController::class, 'refuse']);
    Route::get('/messages',  [MessageController::class, 'index']);
    Route::post('/messages', [MessageController::class, 'store']);
    Route::get('/portfolios',              [PortfolioController::class, 'index']);
    Route::post('/portfolios',             [PortfolioController::class, 'store']);
    Route::delete('/portfolios/{portfolio}', [PortfolioController::class, 'destroy']);
});

