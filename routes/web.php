<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use App\RMVC\Route\Route;

Route::get('/posts/{post}', [PostController::class, 'show'])->name('posts.index')->middleware('verified');
Route::get('/posts/{post}/black/{name}', [PostController::class, 'two'])->name('posts.show')->middleware('verified');
Route::get('/posts', [PostController::class, 'index'])->name('posts.index')->middleware('verified');
Route::get('/', [HomeController::class, 'index'])->name('posts.index')->middleware('verified');
Route::post('/posts', [PostController::class, 'store'])->name('posts.store')->middleware('verified');
