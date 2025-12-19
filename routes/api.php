<?php

use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\FavoriteController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ReviewController;

Route::get('/users', [UserController::class, 'index']);
Route::get('/users/{id}', [UserController::class, 'show']);
Route::post('/users', [UserController::class, 'store']);
Route::patch('/users/{id}', [UserController::class, 'update']);
Route::get('/users/{id}/reviews', [UserController::class, 'reviews']);
Route::get('/users/{id}/favorites', [UserController::class, 'favorites']);

Route::get('/books', [BookController::class, 'index']);
Route::get('/books/{id}', [BookController::class, 'show']);
Route::get('/books/{id}/reviews', [ReviewController::class, 'index']);
Route::post('/users/{userId}/reviews', [ReviewController::class, 'store']);

Route::post('/users/{userId}/favorites', [FavoriteController::class, 'store']);
Route::delete('/users/{userId}/favorites/{bookId}', [FavoriteController::class, 'destroy']);
Route::delete('/users/{userId}/reviews/{bookId}', [ReviewController::class, 'destroy']);

Route::get('/authors', [AuthorController::class, 'index']);
Route::get('/authors/{id}', [AuthorController::class, 'show']);
Route::get('/authors/{id}/books', [AuthorController::class, 'books']);
Route::get('/authors/{id}/books/{bookId}', [AuthorController::class, 'showBook']);



