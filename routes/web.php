<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomepageController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomepageController::class, 'index']);
Route::get('/blog/{post}', [HomepageController::class, 'show']);
Route::get('/blog', [HomepageController::class, 'allBlog']);
// Route::post('/send-message', [MessageController::class, 'store']);

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'index'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth');

Route::prefix('admin')->middleware('auth')->group(function () {

    Route::get('/', [DashboardController::class, 'index']);

    Route::get('/posts/createSlug', [PostController::class, 'createSlug']);
    Route::resource('/posts', PostController::class);

    Route::get('/categories/createSlug', [CategoryController::class, 'createSlug']);
    Route::resource('/categories', CategoryController::class);

    // Route::get('/messages', [MessageController::class, 'index']);
});
