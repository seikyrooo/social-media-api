<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\MessagesController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

// Anything else cannot be an id, and PostgreSQL would answer it with an error.
Route::patterns(array_fill_keys(['post', 'comment'], '[0-9]{1,18}'));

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
        Route::post('messages', [MessagesController::class, 'store']);
        Route::get('messages/{id}', [MessagesController::class, 'show']);
        Route::get('messages/getMessages/{user_id}', [MessagesController::class, 'getMessages']);
        Route::delete('messages/{id}', [MessagesController::class, 'destroy']);
    });
});
