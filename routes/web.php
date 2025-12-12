<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SellerController;
use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Seller\ProductController;
use App\Http\Controllers\Seller\ProductImageController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SellerStoreController;
use App\Http\Controllers\RatingCommentController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Seller\DashboardController as SellerDashboardController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\SellerApprovalController as AdminSellerApprovalController;
use App\Http\Controllers\Admin\MailTestController as AdminMailTestController;
use App\Http\Controllers\Seller\ReportController as SellerReportController;
use App\Http\Controllers\LocationController;
use Illuminate\Support\Facades\Route;

// Public Catalog Routes
Route::get('/', [CatalogController::class, 'index'])->name('home');
Route::get('/products/{slug}', [CatalogController::class, 'show'])->name('products.show');
Route::get('/search', [CatalogController::class, 'search'])->name('search');
Route::get('/categories/{slug}', [CategoryController::class, 'show'])->name('categories.show');
Route::get('/stores/{id}', [SellerController::class, 'show'])->name('stores.show');

// Location API (Public)
Route::get('/api/locations/cities', [LocationController::class, 'getCities'])->name('api.locations.cities');


Route::get('/dashboard', function () {
    $user = auth()->user();
    if ($user) {
        $service = app(\App\Services\AuthRedirectService::class);
        return redirect()->to($service->targetRoute($user));
    }
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/seller/pending', function () {
        return view('seller.pending');
    })->name('seller.pending');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

// Seller Registration Routes
Route::get('/seller/register', [SellerController::class, 'create'])->name('seller.register');
Route::post('/seller/register', [SellerController::class, 'store']);

// Seller Product Management (must be authenticated & verified seller)
Route::middleware(['auth', 'seller', 'seller.approved'])->prefix('seller')->name('seller.')->group(function () {
    Route::resource('products', ProductController::class);
    Route::post('products/{product}/toggle-status', [ProductController::class, 'toggleStatus'])->name('products.toggle-status');
    Route::post('products/{product}/images', [ProductImageController::class, 'store'])->name('products.images.store');
    Route::post('products/{product}/images/reorder', [ProductImageController::class, 'reorder'])->name('products.images.reorder');
    Route::delete('product-images/{image}', [ProductImageController::class, 'destroy'])->name('product-images.destroy');
    Route::post('product-images/{image}/set-primary', [ProductImageController::class, 'setPrimary'])->name('product-images.set-primary');
});

// Rating & Comment Routes
// Guest dapat menulis review tanpa login (dengan aktivasi email)
Route::post('/products/{product}/reviews/guest', [RatingCommentController::class, 'storeGuest'])->name('reviews.store-guest');
Route::get('/reviews/activate/{token}', [RatingCommentController::class, 'activate'])->name('reviews.activate');

Route::middleware('auth')->group(function () {
    Route::post('/products/{product}/reviews', [RatingCommentController::class, 'store'])->name('reviews.store');
    Route::put('/reviews/{review}', [RatingCommentController::class, 'update'])->name('reviews.update');
    Route::delete('/reviews/{review}', [RatingCommentController::class, 'destroy'])->name('reviews.destroy');
    Route::post('/reviews/{review}/helpful', [RatingCommentController::class, 'markHelpful'])->name('reviews.helpful');
});

// Seller Review Management
Route::middleware(['auth', 'seller'])->prefix('seller')->name('seller.')->group(function () {
    Route::get('reviews', [\App\Http\Controllers\Seller\ReviewController::class, 'index'])->name('reviews.index');
    Route::get('reviews/{review}', [\App\Http\Controllers\Seller\ReviewController::class, 'show'])->name('reviews.show');
});

// Admin Dashboard
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    // Admin Reports
    Route::get('reports', [AdminReportController::class, 'index'])->name('reports.index');
    Route::get('reports/sellers', [AdminReportController::class, 'sellerReport'])->name('reports.sellers');
    Route::get('reports/sellers-by-location', [AdminReportController::class, 'sellerByLocationReport'])->name('reports.sellers-location');
    Route::get('reports/products-rating', [AdminReportController::class, 'productRatingReport'])->name('reports.products-rating');
    // Seller approvals
    Route::get('sellers', [AdminSellerApprovalController::class, 'index'])->name('sellers.index');
    Route::get('sellers/{seller}', [AdminSellerApprovalController::class, 'show'])->name('sellers.show');
    Route::post('sellers/{seller}/approve', [AdminSellerApprovalController::class, 'approve'])->name('sellers.approve');
    Route::post('sellers/{seller}/reject', [AdminSellerApprovalController::class, 'reject'])->name('sellers.reject');
    // Mail test
    Route::get('mail-test', [AdminMailTestController::class, 'index'])->name('mail.test');
    Route::post('mail-test', [AdminMailTestController::class, 'send'])->name('mail.test.send');
});

// Seller Dashboard
Route::middleware(['auth', 'seller'])->prefix('seller')->name('seller.')->group(function () {
    Route::get('dashboard', [SellerDashboardController::class, 'index'])->name('dashboard');
    // Seller Reports
    Route::get('reports', [SellerReportController::class, 'index'])->name('reports.index');
    Route::get('reports/product-stock', [SellerReportController::class, 'productStockReport'])->name('reports.product-stock');
    Route::get('reports/product-rating', [SellerReportController::class, 'productByRatingReport'])->name('reports.product-rating');
    Route::get('reports/low-stock', [SellerReportController::class, 'lowStockReport'])->name('reports.low-stock');
});
