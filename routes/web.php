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

// ==================== SEO MANAGEMENT ROUTES ====================
use App\Http\Controllers\Backend\Seo\SeoController;

Route::get('/sitemap.xml', [SeoController::class, 'publicSitemap'])->name('seo.sitemap.xml');
Route::get('/robots.txt', [SeoController::class, 'publicRobots'])->name('seo.robots.txt');

Route::middleware(['auth'])->prefix('admin/seo')->name('admin.seo.')->group(function () {
    Route::get('/', [SeoController::class, 'index'])->name('index');
    Route::post('/global', [SeoController::class, 'updateGlobal'])->name('global.update');
    Route::post('/page', [SeoController::class, 'savePageMeta'])->name('page.save');
    Route::delete('/page/{seoMeta}', [SeoController::class, 'deletePageMeta'])->name('page.delete');
    Route::post('/schema', [SeoController::class, 'updateSchema'])->name('schema.update');
    Route::post('/sitemap', [SeoController::class, 'updateSitemap'])->name('sitemap.update');
    Route::post('/robots', [SeoController::class, 'updateRobots'])->name('robots.update');
    Route::post('/robots/reset', [SeoController::class, 'resetRobots'])->name('robots.reset');
    Route::post('/redirects', [SeoController::class, 'storeRedirect'])->name('redirects.store');
    Route::post('/redirects/{redirect}/toggle', [SeoController::class, 'toggleRedirect'])->name('redirects.toggle');
    Route::delete('/redirects/{redirect}', [SeoController::class, 'deleteRedirect'])->name('redirects.delete');
    Route::get('/redirects/export-csv', [SeoController::class, 'exportRedirectsCsv'])->name('redirects.export');
    Route::post('/redirects/import-csv', [SeoController::class, 'importRedirectsCsv'])->name('redirects.import');
    Route::post('/404/{log}/redirect', [SeoController::class, 'createRedirectFrom404'])->name('404.redirect');
    Route::post('/404/clear', [SeoController::class, 'clear404Logs'])->name('404.clear');
    Route::post('/bulk', [SeoController::class, 'bulkUpdateMeta'])->name('bulk.update');
    Route::post('/image-alt', [SeoController::class, 'saveImageAlt'])->name('image_alt.save');
    Route::post('/integrations', [SeoController::class, 'updateIntegrations'])->name('integrations.update');
    Route::post('/permissions', [SeoController::class, 'updatePermissions'])->name('permissions.update');
    Route::get('/export-json', [SeoController::class, 'exportAllJson'])->name('export.json');
    Route::post('/import-json', [SeoController::class, 'importAllJson'])->name('import.json');
});
