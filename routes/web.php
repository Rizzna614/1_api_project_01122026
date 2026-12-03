<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/books-create', function () {
    return view('books.form');
});

Route::post('/books', [BookController::class, 'store']);
