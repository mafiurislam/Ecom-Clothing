<?php

use App\Http\Controllers\LimeRoadController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LimeRoadController::class, 'index'])->name('home');

// Storefront AJAX / WebView API endpoints backed by SQLite
Route::post('/api/orders', [LimeRoadController::class, 'placeOrder'])->name('api.orders.place');
Route::post('/api/looks', [LimeRoadController::class, 'createLook'])->name('api.looks.create');
Route::post('/api/like', [LimeRoadController::class, 'toggleLike'])->name('api.like.toggle');
Route::post('/api/products/{product}/reviews', [LimeRoadController::class, 'addReview'])->name('api.products.review');
Route::get('/api/image-proxy', [LimeRoadController::class, 'imageProxy'])->name('api.image.proxy');
Route::get('/p/{product}', [LimeRoadController::class, 'productCard'])->name('product.card');

// Admin Authentication Routes
Route::get('/admin/login', [LimeRoadController::class, 'adminLoginForm'])->name('admin.login');
Route::post('/admin/login', [LimeRoadController::class, 'adminLogin'])->name('admin.login.submit');
Route::match(['get', 'post'], '/admin/logout', [LimeRoadController::class, 'adminLogout'])->name('admin.logout');

// Premium Full-CRUD E-Commerce Admin Dashboard (Protected by admin12345 / admin123)
Route::middleware('admin.auth')->group(function () {
    Route::get('/admin', [LimeRoadController::class, 'admin'])->name('admin.dashboard');
    Route::post('/admin/settings', [LimeRoadController::class, 'adminUpdateSettings'])->name('admin.settings.update');

    // Banners CRUD
    Route::post('/admin/banners', [LimeRoadController::class, 'adminStoreBanner'])->name('admin.banners.store');
    Route::post('/admin/banners/{banner}/update', [LimeRoadController::class, 'adminUpdateBanner'])->name('admin.banners.update');
    Route::post('/admin/banners/{banner}/delete', [LimeRoadController::class, 'adminDeleteBanner'])->name('admin.banners.delete');

    // Categories CRUD
    Route::post('/admin/categories', [LimeRoadController::class, 'adminStoreCategory'])->name('admin.categories.store');
    Route::post('/admin/categories/{category}/update', [LimeRoadController::class, 'adminUpdateCategory'])->name('admin.categories.update');
    Route::post('/admin/categories/{category}/delete', [LimeRoadController::class, 'adminDeleteCategory'])->name('admin.categories.delete');

    // Products CRUD
    Route::post('/admin/products', [LimeRoadController::class, 'adminStoreProduct'])->name('admin.products.store');
    Route::post('/admin/products/{product}/update', [LimeRoadController::class, 'adminUpdateProduct'])->name('admin.products.update');
    Route::post('/admin/products/{product}/delete', [LimeRoadController::class, 'adminDeleteProduct'])->name('admin.products.delete');

    // Scrapbook Looks CRUD
    Route::post('/admin/looks', [LimeRoadController::class, 'adminStoreLook'])->name('admin.looks.store');
    Route::post('/admin/looks/{look}/update', [LimeRoadController::class, 'adminUpdateLook'])->name('admin.looks.update');
    Route::post('/admin/looks/{look}/delete', [LimeRoadController::class, 'adminDeleteLook'])->name('admin.looks.delete');

    // Coupons CRUD
    Route::post('/admin/coupons', [LimeRoadController::class, 'adminStoreCoupon'])->name('admin.coupons.store');
    Route::post('/admin/coupons/{coupon}/delete', [LimeRoadController::class, 'adminDeleteCoupon'])->name('admin.coupons.delete');

    // Orders & Reviews Management
    Route::post('/admin/orders/{order}/status', [LimeRoadController::class, 'adminUpdateOrder'])->name('admin.orders.status');
    Route::post('/admin/orders/{order}/delete', [LimeRoadController::class, 'adminDeleteOrder'])->name('admin.orders.delete');
    Route::post('/admin/reviews/{review}/delete', [LimeRoadController::class, 'adminDeleteReview'])->name('admin.reviews.delete');
});
