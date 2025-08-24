<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('posts', PostController::class);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/posts/{postId}/comments', [CommentController::class, 'index']); // Show all comments for a post
    Route::get('/comments/{id}', [CommentController::class, 'show']); // Show single comment
    Route::post('/comments', [CommentController::class, 'store']); // Create comment
    Route::put('/comments/{id}', [CommentController::class, 'update']); // Update comment
    Route::delete('/comments/{id}', [CommentController::class, 'destroy']); // Soft delete comment
});
