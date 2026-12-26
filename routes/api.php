<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

// Lists the endpoints, so opening the address in a browser shows what is there.
Route::get('/', fn () => response()->json(
    collect(Route::getRoutes())
        ->filter(fn ($route) => str_starts_with($route->uri(), 'api/'))
        ->sortBy(fn ($route) => $route->uri())
        ->map(fn ($route) => $route->methods()[0].' /'.$route->uri())
        ->values(),
    options: JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES,
));

Route::prefix('api')->group(function () {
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
});
