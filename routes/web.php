<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\User\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', [UserController::class, 'index']);

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

//admin routes

Route::get('/dashboard', [AdminController::class, 'index']);

//categories route
Route::get('categories', [AdminController::class, 'categories']);
Route::post('/add-category', [CategoryController::class, 'store']);

Route::get('/edit-category/{id}', [CategoryController::class, 'edit']);
Route::post('/update-category/{id}', [CategoryController::class, 'update']);
Route::get('/delete-category/{id}', [CategoryController::class, 'destroy']);
//products route
Route::get('products', [AdminController::class, 'products']);
