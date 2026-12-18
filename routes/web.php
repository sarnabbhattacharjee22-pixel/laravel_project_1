<?php

use App\Http\Controllers\Backend\CategoryController;
use App\Http\Controllers\Backend\Product\ProductController;
use App\Http\Controllers\Backend\ProfileController as BackendProfileController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/category', [CategoryController::class, 'index'])->name('category.index');
    Route::post('/category', [CategoryController::class, 'store'])->name('category.store');
    Route::post('/category/subcategory', [CategoryController::class, 'storeSubcategory'])->name('category.subcategories.store');
    Route::delete('/category/{category}', [CategoryController::class, 'destroy'])->name('category.destroy');
});

Route::middleware('auth')->prefix('/admin')->name('admin.')->group(function () {
    Route::get('/profile', [BackendProfileController::class, 'edit'])->name('profile.index');
    Route::get('/profile/cover', [BackendProfileController::class, 'showCover'])->name('profile.cover');
    Route::post('/profile', [BackendProfileController::class, 'update'])->name('profile.update.own');
    Route::post('/info', [BackendProfileController::class, 'user_info_update'])->name('profile.update.info');
    Route::post('/image', [BackendProfileController::class, 'user_image_update'])->name('profile.update.image');

    Route::get('/category', [CategoryController::class, 'index'])->name('category.index');



    //**PRODUCTS UPDATE */
    Route::prefix('product')->name('product.')->group(function(){
    Route::get('/', [ProductController::class, 'index'])->name('index');
    Route::post('/', [ProductController::class, 'store'])->name('store');
});

});

require __DIR__.'/auth.php';
