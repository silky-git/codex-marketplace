<?php

use Illuminate\Support\Facades\Route;
use Modules\Marketplace\Http\Controllers\Api\V2\CartController;
use Modules\Marketplace\Http\Controllers\Api\V2\QuotationController;
use Modules\Marketplace\Http\Controllers\Api\V2\CompanyController;



Route::post('vendor-registration', [\Modules\Marketplace\Http\Controllers\Api\V2\NewVendorRegistrationController::class, 'store']);
Route::post('signup', [\Modules\Marketplace\Http\Controllers\Auth\SignupController::class, 'store']);
Route::get('api/public/certificate/{userId}', [\Modules\Marketplace\Http\Controllers\Api\V2\CertificateController::class, 'show']);
// Public Routes
Route::group(['middleware' => ['api-language'], 'prefix' => 'api/marketplace'], function () {
    Route::get('home-page', [\Modules\Marketplace\Http\Controllers\Api\V2\HomeController::class, 'index']);
    Route::get('categories-lists', \Modules\Marketplace\Http\Controllers\Api\CategoryController::class);
    Route::get('vendors', [\Modules\Marketplace\Http\Controllers\Api\V2\VendorsController::class, 'index']);
    Route::get('products', [\Modules\Marketplace\Http\Controllers\Api\V2\ProductsController::class, 'index']);
    Route::get('single-product/{id}', [\Modules\Marketplace\Http\Controllers\Api\V2\ProductsController::class, 'show']);
    Route::get('bundles', [\Modules\Marketplace\Http\Controllers\Api\V2\BundleItemController::class, 'index']);
    Route::get('product_reviews/{id}', [\Modules\Marketplace\Http\Controllers\Api\V2\ProductsReviews::class, 'index']);
    Route::get('vendor_reviews/{id}', [\Modules\Marketplace\Http\Controllers\Api\V2\VendorsReviews::class, 'index']);
    Route::get('payments/methods', [\Modules\Marketplace\Http\Controllers\Api\V2\PaymentMethodController::class, 'index']);
});

// Organization-specific event authentication is verified before the inbox transaction.
Route::post('api/marketplace/nexus/events/{company}', [\Modules\Marketplace\Http\Controllers\Api\V2\NexusOrderController::class, 'receive'])->whereNumber('company');

// Protected Routes
Route::api('marketplace', function () {
    Route::get('nexus/orders', [\Modules\Marketplace\Http\Controllers\Api\V2\NexusOrderController::class, 'index'])->middleware('auth:api');
    Route::post('nexus/launch', \Modules\Marketplace\Http\Controllers\Api\V2\NexusLaunchController::class)->middleware('auth:api');
    Route::get('buyer-rfqs', \Modules\Marketplace\Http\Controllers\Api\V2\BuyerRfqController::class)->middleware('auth:api');

    Route::group(['prefix' => 'cart', 'middleware' => ['api-language']], function () {
        Route::get('/', [CartController::class, 'cart']);
        Route::post('/', [CartController::class, 'addProducts']);
        Route::post('/update-product-quantity', [CartController::class, 'updateProduct']);
        Route::post('/update-cart-products', [CartController::class, 'updateProducts']);
        Route::delete('/{id}', [CartController::class, 'deleteProduct']);
        Route::post('/empty', [CartController::class, 'emptyCart']);
        Route::get('/bundle/{id}', [CartController::class, 'addBundle']);
    });

    Route::group(['prefix' => 'order', 'middleware' => ['api-language']], function () {
        Route::get('/', [\Modules\Marketplace\Http\Controllers\Api\V2\OrderController::class, 'index']);
        Route::get('/{id}', [\Modules\Marketplace\Http\Controllers\Api\V2\OrderController::class, 'show']);
        Route::post('/', [\Modules\Marketplace\Http\Controllers\Api\V2\OrderController::class, 'store']);

        Route::get('/{id}/track-order', [\Modules\Marketplace\Http\Controllers\Api\V2\OrderController::class, 'trackOrderDetails']);
    });

    Route::get('wish-list', [\Modules\Marketplace\Http\Controllers\Api\V2\WichListController::class, 'index']);
    Route::get('add-remove-wish-list/{id}', [\Modules\Marketplace\Http\Controllers\Api\V2\WichListController::class, 'store']);

    Route::resource('addresses', \Modules\Marketplace\Http\Controllers\Api\V2\AddressController::class);
    Route::get('address-set-default/{id}', [\Modules\Marketplace\Http\Controllers\Api\V2\AddressController::class, 'updateDefultAddres']);

    Route::post('product_reviews', [\Modules\Marketplace\Http\Controllers\Api\V2\ProductsReviews::class, 'store']);
    Route::post('request-quotation', [QuotationController::class, 'requestQuotation']);
    Route::post('vendor_reviews', [\Modules\Marketplace\Http\Controllers\Api\V2\VendorsReviews::class, 'store']);

    Route::post('vendor/register', [\Modules\Marketplace\Http\Controllers\Api\V2\VendorOnboardingController::class, 'store']);
});

Route::prefix('{company_id}/api/marketplace')->group(function () {
    Route::get('quotations', [QuotationController::class, 'index']);
    Route::get('quotations/{id}', [QuotationController::class, 'show']);
    Route::post('quotations/{id}/accept', [QuotationController::class, 'accept']);
    Route::post('quotations/{id}/reject', [QuotationController::class, 'reject']);

    Route::patch('company/toggle-status', [CompanyController::class, 'toggleStatus']);
    Route::delete('company', [CompanyController::class, 'destroy']);
});
