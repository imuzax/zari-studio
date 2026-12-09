<?php

use App\Http\Controllers\Admin\CatalogAdminController;
use App\Http\Controllers\Admin\ContentAdminController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\SalesController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:admin,staff'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');

    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

    Route::get('/categories', [CatalogAdminController::class, 'categories'])->name('categories.index');
    Route::post('/categories', [CatalogAdminController::class, 'storeCategory'])->name('categories.store');
    Route::put('/categories/{category}', [CatalogAdminController::class, 'updateCategory'])->name('categories.update');
    Route::delete('/categories/{category}', [CatalogAdminController::class, 'destroyCategory'])->name('categories.destroy');

    Route::get('/brands', [CatalogAdminController::class, 'brands'])->name('brands.index');
    Route::post('/brands', [CatalogAdminController::class, 'storeBrand'])->name('brands.store');
    Route::put('/brands/{brand}', [CatalogAdminController::class, 'updateBrand'])->name('brands.update');
    Route::delete('/brands/{brand}', [CatalogAdminController::class, 'destroyBrand'])->name('brands.destroy');

    Route::get('/collections', [CatalogAdminController::class, 'collections'])->name('collections.index');
    Route::post('/collections', [CatalogAdminController::class, 'storeCollection'])->name('collections.store');
    Route::put('/collections/{collection}', [CatalogAdminController::class, 'updateCollection'])->name('collections.update');
    Route::delete('/collections/{collection}', [CatalogAdminController::class, 'destroyCollection'])->name('collections.destroy');

    Route::get('/orders', [SalesController::class, 'orders'])->name('orders.index');
    Route::get('/orders/{order}', [SalesController::class, 'showOrder'])->name('orders.show');
    Route::put('/orders/{order}', [SalesController::class, 'updateOrder'])->name('orders.update');

    Route::get('/customers', [SalesController::class, 'customers'])->name('customers.index');
    Route::get('/customers/{user}', [SalesController::class, 'showCustomer'])->name('customers.show');

    Route::get('/coupons', [ContentAdminController::class, 'coupons'])->name('coupons.index');
    Route::post('/coupons', [ContentAdminController::class, 'storeCoupon'])->name('coupons.store');
    Route::put('/coupons/{coupon}', [ContentAdminController::class, 'updateCoupon'])->name('coupons.update');
    Route::delete('/coupons/{coupon}', [ContentAdminController::class, 'destroyCoupon'])->name('coupons.destroy');

    Route::get('/reviews', [ContentAdminController::class, 'reviews'])->name('reviews.index');
    Route::put('/reviews/{review}', [ContentAdminController::class, 'updateReview'])->name('reviews.update');
    Route::delete('/reviews/{review}', [ContentAdminController::class, 'destroyReview'])->name('reviews.destroy');

    Route::get('/banners', [ContentAdminController::class, 'banners'])->name('banners.index');
    Route::post('/banners', [ContentAdminController::class, 'storeBanner'])->name('banners.store');
    Route::put('/banners/{banner}', [ContentAdminController::class, 'updateBanner'])->name('banners.update');
    Route::delete('/banners/{banner}', [ContentAdminController::class, 'destroyBanner'])->name('banners.destroy');

    Route::get('/reels', [ContentAdminController::class, 'reels'])->name('reels.index');
    Route::post('/reels', [ContentAdminController::class, 'storeReel'])->name('reels.store');
    Route::put('/reels/{reel}', [ContentAdminController::class, 'updateReel'])->name('reels.update');
    Route::delete('/reels/{reel}', [ContentAdminController::class, 'destroyReel'])->name('reels.destroy');

    Route::get('/inquiries', [ContentAdminController::class, 'inquiries'])->name('inquiries.index');
    Route::put('/inquiries/{inquiry}', [ContentAdminController::class, 'updateInquiry'])->name('inquiries.update');

    Route::get('/messages', [ContentAdminController::class, 'messages'])->name('messages.index');
    Route::put('/messages/{message}/read', [ContentAdminController::class, 'readMessage'])->name('messages.read');
    Route::delete('/messages/{message}', [ContentAdminController::class, 'destroyMessage'])->name('messages.destroy');

    Route::get('/pages', [ContentAdminController::class, 'pages'])->name('pages.index');
    Route::post('/pages', [ContentAdminController::class, 'storePage'])->name('pages.store');
    Route::put('/pages/{page}', [ContentAdminController::class, 'updatePage'])->name('pages.update');
    Route::delete('/pages/{page}', [ContentAdminController::class, 'destroyPage'])->name('pages.destroy');

    Route::get('/homepage', [ContentAdminController::class, 'homepage'])->name('homepage.edit');
    Route::put('/homepage', [ContentAdminController::class, 'updateHomepage'])->name('homepage.update');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/settings', [ContentAdminController::class, 'settings'])->name('settings.edit');
    Route::put('/settings', [ContentAdminController::class, 'updateSettings'])->name('settings.update');
    Route::get('/team', [SalesController::class, 'users'])->name('users.index');
    Route::post('/team', [SalesController::class, 'storeUser'])->name('users.store');
    Route::put('/team/{user}', [SalesController::class, 'updateUser'])->name('users.update');
});
