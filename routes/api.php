<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Seller\DashboardController as SellerDashboardController;

Route::middleware('auth')->group(function () {
    Route::prefix('admin')->name('admin.api.')->group(function () {
        Route::get('analytics/products-by-category', [AdminDashboardController::class, 'getProductsByCategoryData']);
        Route::get('analytics/sellers-by-location', [AdminDashboardController::class, 'getSellersByLocationData']);
    });

    Route::prefix('seller')->name('seller.api.')->group(function () {
        Route::get('analytics/product-stocks', [SellerDashboardController::class, 'getProductStocksData']);
        Route::get('analytics/product-ratings', [SellerDashboardController::class, 'getProductRatingsData']);
    });
});

