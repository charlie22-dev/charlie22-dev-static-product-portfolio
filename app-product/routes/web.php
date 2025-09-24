<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProductController;



Route::get('/product', [ProductController::class, 'index'])->name('index');
Route::get('/testimonials', [ProductController::class, 'testimonials'])->name('testimonials');

Route::get('/abouts', [ProductController::class, 'abouts'])->name('abouts');

