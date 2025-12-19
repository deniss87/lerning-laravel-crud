<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\HomeController;
use App\Models\Product;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::resource('products', ProductController::class);