<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController;
use Illuminate\Support\Facades\Auth;

// Welcome page with latest posts
Route::get('/', function () {
    return view('home');
});

// Post resource routes
Route::resource('posts', PostController::class);

// Comment routes (only store and destroy)
Route::post('/posts/{post}/comments', [CommentController::class, 'store'])->name('comments.store');
Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');

// Register authentication routes
Auth::routes();
