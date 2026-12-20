<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

// Lists the endpoints, so opening the address in a browser shows what is there.
Route::get('/', fn () => response()->json(
    collect(Route::getRoutes())
        ->filter(fn ($route) => str_starts_with($route->uri(), 'api/'))
        ->map(fn ($route) => $route->methods()[0].' /'.$route->uri())
        ->values(),
    options: JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES,
));

// Anything else cannot be an id, and PostgreSQL would answer it with an error.
Route::patterns(array_fill_keys(['post', 'comment', 'user', 'message'], '[0-9]{1,18}'));

Route::prefix('api/v1')->group(function () {
    Route::middleware('throttle:10,1')->group(function () {
        Route::post('register', [AuthController::class, 'register']);
        Route::post('login', [AuthController::class, 'login']);
    });

    Route::middleware('auth')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);

        Route::apiResource('posts', PostController::class);
        Route::put('posts/{post}/like', [LikeController::class, 'store']);
        Route::delete('posts/{post}/like', [LikeController::class, 'destroy']);

        Route::apiResource('posts.comments', CommentController::class)->shallow()->only('store', 'destroy');
        Route::apiResource('users.messages', MessageController::class)->shallow()->except('update');
    });
});
