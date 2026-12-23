<?php

use App\Http\Controllers\Admin\CartAdminController;
use App\Http\Controllers\Admin\MainController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\UploadController;
use App\Http\Controllers\Admin\Users\LoginController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ShopMainController;
use App\Http\Controllers\ShopMenuController;
use App\Http\Controllers\ShopProductController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('admin/users/login', [LoginController::class, 'index'])->name('login');
    Route::post('admin/users/login/store', [LoginController::class, 'store'])->middleware('throttle:login');
});

Route::middleware(['auth'])->group(function () {

    Route::post('admin/users/logout', [LoginController::class, 'destroy'])->name('logout');

    Route::prefix('admin')->group(function () {
        Route::get('/', [MainController::class, 'index'])->name('main');
        Route::get('main', [MainController::class, 'index']);

        // Menus
        Route::prefix('menus')->group(function () {
            Route::get('add', [MenuController::class, 'create']);
            Route::post('add', [MenuController::class, 'store']);
            Route::get('list', [MenuController::class, 'index'])->name('list');
            Route::delete('destroy', [MenuController::class, 'destroy']);
            Route::get('edit/{menu}', [MenuController::class, 'show']);
            Route::post('edit/{menu}', [MenuController::class, 'update']);
        });

        // Posts
        Route::prefix('posts')->group(function () {
            Route::get('add', [PostController::class, 'create']);
            Route::post('add', [PostController::class, 'store']);
            Route::get('list', [PostController::class, 'index']);
            Route::delete('destroy', [PostController::class, 'destroy']);
            Route::get('edit/{post}', [PostController::class, 'show']);
            Route::post('edit/{post}', [PostController::class, 'update']);
        });

        // Products
        Route::prefix('products')->group(function () {
            Route::get('add', [ProductController::class, 'create']);
            Route::post('add', [ProductController::class, 'store']);
            Route::get('list', [ProductController::class, 'index']);
            Route::delete('destroy', [ProductController::class, 'destroy']);
            Route::get('edit/{product}', [ProductController::class, 'show']);
            Route::post('edit/{product}', [ProductController::class, 'update']);
        });

        // Upload
        Route::post('upload/services', [UploadController::class, 'store']);

        // Orders
        Route::get('customers', [CartAdminController::class, 'index']);
        Route::get('customers/view/{customer}', [CartAdminController::class, 'show']);
        Route::delete('customers/destroy', [CartAdminController::class, 'destroy']);

        // Sliders
        Route::prefix('sliders')->group(function () {
            Route::get('add', [SliderController::class, 'create']);
            Route::post('add', [SliderController::class, 'store']);
            Route::get('list', [SliderController::class, 'index']);
            Route::delete('destroy', [SliderController::class, 'destroy']);
            Route::get('edit/{slider}', [SliderController::class, 'show']);
            Route::post('edit/{slider}', [SliderController::class, 'update']);
        });
    });
});

Route::get('/', [ShopMainController::class, 'index']);
Route::post('/services/load-product', [ShopMainController::class, 'loadProduct']);
Route::get('category/{id}-{slug}.html', [ShopMenuController::class, 'index'])->whereNumber('id');
Route::get('product/{id}-{slug}.html', [ShopProductController::class, 'index'])->whereNumber('id');
Route::post('/add-cart', [CartController::class, 'index']);
Route::get('carts', [CartController::class, 'show']);
Route::post('update-cart', [CartController::class, 'update']);
Route::post('carts/delete/{id}', [CartController::class, 'remove'])->whereNumber('id');
Route::post('carts', [CartController::class, 'addCart']);
