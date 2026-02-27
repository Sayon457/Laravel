<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\User\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', [UserController::class, 'index']);

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

//admin routes

Route::get('/dashboard', [AdminController::class, 'index']);

Route::get('categories', [AdminController::class, 'categories']);
Route::get('products', [AdminController::class, 'products']);
