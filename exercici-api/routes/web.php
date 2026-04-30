<?php

use App\Http\Controllers\FavoritController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PostController::class, 'index'])->name('posts.index');
Route::get('/posts/{id}', [PostController::class, 'show'])->name('posts.show');
Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
Route::put('/posts/{id}', [PostController::class, 'update'])->name('posts.update');
Route::delete('/posts/{id}', [PostController::class, 'destroy'])->name('posts.destroy');

Route::post('/favorits', [FavoritController::class, 'store'])->name('favorits.store');
Route::get('/favorits', [FavoritController::class, 'index'])->name('favorits.index');
Route::delete('/favorits/{postId}', [FavoritController::class, 'destroy'])->name('favorits.destroy');