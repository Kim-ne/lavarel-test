<?php

use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\Api\ProductController as ApiProductController;
use App\Http\Controllers\Api\v1\ProductTestController;
use App\Http\Controllers\fontend\ProductController;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

//api
Route::get('/products',[ApiProductController::class,'index'])->name('api.products.index');
Route::get('/posts',[PostController::class,'index'])->name('api.posts.index');
Route::post('/posts/create',[PostController::class,'store'])->name('api.posts.store');
Route::put('/posts/update/{id}',[PostController::class,'update'])->name('api.posts.update');
Route::delete('/posts/delete/{id}',[PostController::class,'destroy'])->name('api.posts.delete');

Route::apiResource('productTest', ProductTestController::class);