<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\EmprestimoController;
use App\Http\Controllers\ReportController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/graficos', [HomeController::class, 'charts'])->name('charts.index');
Route::get('/relatorios', [ReportController::class, 'index'])->name('reports.index');

Route::resource('books', BookController::class);      
Route::resource('authors', AuthorController::class);  
Route::resource('categories', CategoryController::class); 
Route::resource('clients', ClienteController::class);
Route::resource('emprestimos', EmprestimoController::class);

// Rotas para relatórios PDF
Route::get('/reports/books', [ReportController::class, 'books'])->name('reports.books');
Route::get('/reports/emprestimos', [ReportController::class, 'emprestimos'])->name('reports.emprestimos');

Route::fallback(function () {
    return redirect()->route('home');
});