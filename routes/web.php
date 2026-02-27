<?php

use App\Http\Controllers\backend\ProductTest1Controller;
use App\Http\Controllers\fontend\AuthController;
use App\Http\Controllers\fontend\CartController;
use App\Http\Controllers\fontend\HomeController;
use App\Http\Controllers\fontend\PostController;
use App\Http\Controllers\LangController;
use App\Http\Controllers\fontend\ProductController;
use App\Http\Controllers\TestApiController;
use Illuminate\Container\Attributes\Auth;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

Route::middleware('lang')->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/cart', [CartController::class, 'cart'])->name('cart.index');
    Route::get('/add-cart/{id}', [CartController::class, 'addItem'])->name('cart.add');
    Route::put('/cart', [CartController::class, 'update'])->name('cart.update');
    Route::get('/delete-to-cart/{id}', [CartController::class, 'delItem'])->name('cart.delete');
    Route::get('/order', [CartController::class, 'order'])->name('cart.order');
    Route::post('/order', [CartController::class, 'orderPost'])->name('cart.orderpost');
    Route::get('/order-complete', [CartController::class, 'compeled'])->name('cart.compeled');
    Route::get('/cart-empty', [CartController::class, 'empty'])->name('cart.empty');
    // đa ngôn ngữ
    Route::get('/lang/{lang}', [LangController::class, 'selectLang'])->name('lang.select');
    // blog
    Route::get('/post', [PostController::class, 'index'])->name('post');
    Route::get('/post/{id}', [PostController::class, 'detail'])->name('post.detail');
    //
    Route::get('/about', [HomeController::class, 'about'])->name('about');

    // nhóm có middleware
    Route::middleware(['login-customer'])->group(function () {
        Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
        Route::get('/logout', [AuthController::class, 'logout'])
            // ->middleware('login-customer')
            ->name('logout');
    });


});


//auth login
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'loginPost'])->name('login.post');

//route chạy cmd
Route::get('/cmd',function(){
    // Artisan::call('key:generate');
    // Artisan::output();
    Artisan::call('config:cache');
    Artisan::call('config:clear');
    return 'cmd done!';
});


//test
Route::get('/test-mail', [HomeController::class, 'testmail'])->name('testmail');
Route::post('/test-mail', [HomeController::class, 'testmailPost'])->name('testmail.post');

// test api
Route::get('/testgetpost', [TestApiController::class, 'index'])->name('testapi.index');
Route::get('/testcreatepost', [TestApiController::class, 'store'])->name('testapi.store');
//route động
Route::get('/{alias}/{id}', [ProductController::class, 'detail'])->name('products.detail');
Route::apiResource('productTest1', ProductTest1Controller::class);