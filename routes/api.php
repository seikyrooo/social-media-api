<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommentsController;
use App\Http\Controllers\LikesController;
use App\Http\Controllers\MessagesController;
use App\Http\Controllers\PostsController;
use Illuminate\Support\Facades\Route;

Route::prefix('api/v1')->group(function () {
    Route::middleware('throttle:10,1')->group(function () {
        Route::post('register', [AuthController::class, 'register']);
        Route::post('login', [AuthController::class, 'login']);
    });

    Route::middleware('auth')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);

        Route::get('posts', [PostsController::class, 'index']);
        Route::post('posts', [PostsController::class, 'store']);
        Route::get('posts/{id}', [PostsController::class, 'show']);
        Route::put('posts/{id}', [PostsController::class, 'update']);
        Route::delete('posts/{id}', [PostsController::class, 'destroy']);

        Route::post('comments', [CommentsController::class, 'store']);
        Route::delete('comments/{id}', [CommentsController::class, 'destroy']);

        Route::post('likes', [LikesController::class, 'store']);
        Route::delete('likes/{id}', [LikesController::class, 'destroy']);

        Route::post('messages', [MessagesController::class, 'store']);
        Route::get('messages/{id}', [MessagesController::class, 'show']);
        Route::get('messages/getMessages/{user_id}', [MessagesController::class, 'getMessages']);
        Route::delete('messages/{id}', [MessagesController::class, 'destroy']);
    });
});
