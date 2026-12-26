<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::middleware('throttle:10,1')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
});

// Reading needs no token, writing does.
Route::apiResource('posts', PostController::class)->only('index', 'show');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('user', [AuthController::class, 'show']);
    Route::post('logout', [AuthController::class, 'logout']);

    Route::apiResource('posts', PostController::class)->except('index', 'show');
    Route::apiResource('posts.comments', CommentController::class)->shallow()->only('store', 'destroy');
});
