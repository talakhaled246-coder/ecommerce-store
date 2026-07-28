<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PostController;
Route::get('/', [ProductController::class,'index']);

Route::get('/about', function () {
    return view('about');
});

Route::get('/contact', function () {
    return view('contact');
});

Route::get('/products/{id}', function ($id) {
    return "You are now viewing the product with ID: $id";
});
Route::resource('posts', PostController::class);