<?php

use App\Http\Controllers\CommentsController;
use App\Http\Controllers\LikesController;
use App\Http\Controllers\MessagesController;
use App\Http\Controllers\PostsController;
use App\Http\Controllers\JWTAuthController;
use App\Http\Middleware\JWTMiddleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function() {
    //  Handle Auth
    Route::post('/register', [JWTAuthController::class, 'register']);
    Route::post('/login', [JWTAuthController::class, 'login']);

    // Posts
    Route::middleware(JWTMiddleware::class)->prefix('posts')->group(function () {
        Route::get('/', [PostsController::class, 'index']); // Mendapatkan semua data posts
        Route::post('/', [PostsController::class, 'store']); // Menambahkan data posts
        Route::get('/{id}', [PostsController::class, 'show']); // Mencari data posts
        Route::put('/{id}', [PostsController::class, 'update']); // Mengubah data posts
        Route::delete('/{id}', [PostsController::class, 'destroy']); // Menghapus data posts
    });

    // Comments
    Route::middleware(JWTMiddleware::class)->prefix('comments')->group(function () {
        Route::post('/', [CommentsController::class, 'store']); // Menambahkan data message
        Route::delete('/{id}', [CommentsController::class, 'destroy']); // Menghapus data message
    });
    // Likes
    Route::middleware(JWTMiddleware::class)->prefix('likes')->group(function () {
        Route::post('/', [LikesController::class, 'store']); // Menambahkan data like
        Route::delete('/{id}', [LikesController::class, 'destroy']); // Menghapus data like
    });
    // Messages
    Route::middleware(JWTMiddleware::class)->prefix('messages')->group(function () {
        Route::post('/', [MessagesController::class, 'store']); // Kirim Message
        Route::get('/{id}', [MessagesController::class, 'show']); // Melihat detail message
        Route::get('/getMessages/{user_id}', [MessagesController::class, 'getMessages']); // Melihat message by user_id
        Route::delete('/{id}', [MessagesController::class, 'destroy']); // Menghapus data message
    });
});
