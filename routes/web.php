<?php

use App\Http\Controllers\Admin\CategoryContoller;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\TagController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get(
    '/',
    [HomeController::class, 'index']
)->name('home');

Route::get('/contacts', function () {
    return view('contacts');
});

Route::prefix('/admin/v1')->name('admin.v1.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('/posts', AdminPostController::class);
    Route::resource('/category', CategoryContoller::class);
    Route::resource('/tags', TagController::class);
    Route::resource('/users', UserController::class);
});
