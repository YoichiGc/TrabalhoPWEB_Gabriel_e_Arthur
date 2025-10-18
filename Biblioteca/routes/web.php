<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\CategoryController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::resource('books', BookController::class);      
Route::resource('authors', AuthorController::class);  
Route::resource('categories', CategoryController::class); 

Route::fallback(function () {
    return redirect()->route('home');
});