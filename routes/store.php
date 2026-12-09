<?php

use App\Http\Controllers\Store\AccountController;
use App\Http\Controllers\Store\CartController;
use App\Http\Controllers\Store\CatalogController;
use App\Http\Controllers\Store\CheckoutController;
use App\Http\Controllers\Store\ContentController;
use App\Http\Controllers\Store\HomeController;
use App\Http\Controllers\Store\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/products', [CatalogController::class, 'index'])->name('products.index');
Route::get('/product/{product:slug}', [CatalogController::class, 'show'])->name('products.show');
Route::post('/product/{product:slug}/reviews', [CatalogController::class, 'review'])->middleware('throttle:public-forms')->name('products.reviews.store');

Route::get('/collections', [ContentController::class, 'collections'])->name('collections.index');
Route::get('/collection/{collection:slug}', [ContentController::class, 'collection'])->name('collections.show');
Route::get('/blog', [ContentController::class, 'blog'])->name('blog.index');
Route::get('/blog/{page:slug}', [ContentController::class, 'page'])->name('blog.show');
Route::get('/page/{page:slug}', [ContentController::class, 'page'])->name('pages.show');
Route::get('/contact', [ContentController::class, 'contact'])->name('contact');
Route::post('/contact', [ContentController::class, 'sendContact'])->middleware('throttle:public-forms')->name('contact.store');
Route::get('/bulk-orders', [ContentController::class, 'bulk'])->name('bulk.index');
Route::post('/bulk-orders', [ContentController::class, 'sendBulk'])->middleware('throttle:public-forms')->name('bulk.store');

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/coupon', [CartController::class, 'coupon'])->middleware('throttle:public-forms')->name('cart.coupon');
Route::delete('/cart/coupon', [CartController::class, 'removeCoupon'])->name('cart.coupon.destroy');
Route::post('/cart', [CartController::class, 'store'])->middleware('throttle:public-forms')->name('cart.store');
Route::patch('/cart/{key}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/{key}', [CartController::class, 'destroy'])->name('cart.destroy');

Route::get('/checkout', [CheckoutController::class, 'create'])->name('checkout.create');
Route::post('/checkout', [CheckoutController::class, 'store'])->middleware('throttle:public-forms')->name('checkout.store');
Route::get('/order/confirmed/{order}', [CheckoutController::class, 'success'])->middleware('signed')->name('checkout.success');

Route::middleware('auth')->group(function () {
    Route::get('/account', [AccountController::class, 'index'])->name('account.index');
    Route::put('/account/profile', [AccountController::class, 'updateProfile'])->name('account.profile');
    Route::get('/account/orders', [AccountController::class, 'orders'])->name('account.orders');
    Route::get('/account/orders/{order}', [AccountController::class, 'showOrder'])->name('account.orders.show');
    Route::post('/account/addresses', [AccountController::class, 'storeAddress'])->name('account.addresses.store');
    Route::delete('/account/addresses/{address}', [AccountController::class, 'destroyAddress'])->name('account.addresses.destroy');
    Route::get('/wishlist', [AccountController::class, 'wishlist'])->name('wishlist.index');
    Route::post('/wishlist/{product}', [AccountController::class, 'toggleWishlist'])->name('wishlist.toggle');
});

Route::get('/sitemap.xml', [SitemapController::class, '__invoke'])->name('sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');
