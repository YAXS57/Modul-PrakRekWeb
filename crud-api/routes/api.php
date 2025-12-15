<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\AuthController;

// --- PUBLIC ROUTES (Bisa diakses siapa saja) ---
// 1. Register & Login
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// 2. Melihat postingan (index & show) tidak butuh login
Route::get('/posts', [PostController::class, 'index']);
Route::get('/posts/{id}', [PostController::class, 'show']);


// --- PROTECTED ROUTES (Harus Login / Punya Token) ---
Route::middleware('auth:sanctum')->group(function () {
    // 1. Logout
    Route::post('/logout', [AuthController::class, 'logout']);

    // 2. Manipulasi Postingan (Create, Update, Delete)
    Route::post('/posts', [PostController::class, 'store']);
    Route::put('/posts/{id}', [PostController::class, 'update']);
    Route::delete('/posts/{id}', [PostController::class, 'destroy']);

    // 3. Info User
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
});