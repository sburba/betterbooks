<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BookController;
use Illuminate\Support\Facades\Route;


Route::get('/books', [BookController::class, 'getBooks']);
Route::post('/book', [BookController::class, 'createBook']);
Route::get('/categories', [CategoryController::class, 'getCategories']);
