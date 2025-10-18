<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;

// Home page
Route::get('/', function () {
    return redirect('/books');
});

// Books routes (no login required)
Route::resource('books', BookController::class);
