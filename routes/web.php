<?php

use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BookController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('authors')->group(function () {
    Route::get('', [AuthorController::class, 'index'])->name('authors.index');
    Route::get('create', [AuthorController::class, 'create'])->name('authors.create');
    Route::post('', [AuthorController::class, 'store'])->name('authors.store');
    Route::get('{author}', [AuthorController::class, 'edit'])->name('authors.edit');
    Route::patch('{author}', [AuthorController::class, 'update'])->name('authors.update');
});

Route::prefix('books')->group(function () {
    Route::get('', [BookController::class, 'index'])->name('books.index');
    Route::get('create', [BookController::class, 'create'])->name('books.create');
    Route::post('', [BookController::class, 'store'])->name('books.store');
    Route::get('{book}', [BookController::class, 'edit'])->name('books.edit');
    Route::patch('{book}', [BookController::class, 'update'])->name('books.update');
    Route::delete('{book}', [BookController::class, 'destroy'])->name('books.destroy');
});

