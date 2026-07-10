<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;

// Auth routes
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

// Public route - sab dekh sakte hain
Route::get('/posts', [PostController::class, 'index']);

// Protected write routes (Admin + Editor)
Route::middleware(['auth:sanctum', 'check.role:admin,editor'])->group(function () {
    Route::post('/posts', [PostController::class, 'store']);
    Route::put('/posts/{id}', [PostController::class, 'update']);
});

// Strictly Admin only

Route::middleware(['auth:sanctum', 'check.role:admin'])->group(function () {
    Route::delete('/posts/{id}', [PostController::class, 'destroy']);
    Route::get('/users', [UserController::class, 'index']);
    Route::delete('/users/{id}', [UserController::class, 'destroy']);
});