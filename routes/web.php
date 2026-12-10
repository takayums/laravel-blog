<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get(
    '/',
    [HomeController::class, 'index']
)->name('home');

Route::get('/contacts', function () {
    return view('contacts');
});

Route::resource('/posts', PostController::class);

Route::resource('/category', CategoryController::class);
