<?php

use Illuminate\Support\Facades\Route;
use Modules\Marketplace\Http\Controllers\Api\AddressController;
use Modules\Marketplace\Http\Controllers\Api\CartController;
use Modules\Marketplace\Http\Controllers\Api\GetAllCitiesController;
use Modules\Marketplace\Http\Controllers\Api\MainCategorySubCategoriesController;
use Modules\Marketplace\Http\Controllers\Api\Products\FeaturedProductsController;
use Modules\Marketplace\Http\Controllers\Api\SimilarProductsController;
use Modules\Marketplace\Http\Controllers\Api\SubcategoriesController;
use Modules\Marketplace\Http\Controllers\Api\VendorItemsController;
use Modules\Marketplace\Http\Controllers\Api\CompanyInfoController;
use Modules\Marketplace\Http\Controllers\Api\OrderController;
use Modules\Marketplace\Http\Controllers\Auth\SignupController;

/**
 * 'admin' middleware and 'marketplace' prefix applied to all routes (including names)
 *
 * @see \App\Providers\Route::register
 */

Route::admin('marketplace', function () {
    Route::get('/',[\Modules\Marketplace\Http\Controllers\Main::class,'index'])->name('home');
    Route::view('/category/{id}','marketplace::category', ['title' => 'Category'])->name('category');
    Route::get('subcategories/{parentCategoryId}', SubcategoriesController::class)
    ->name('subcategories');
    Route::get('get-related-items/{category_id}',[SubcategoriesController::class,'getRelatedItems'])->name('get-related-items');

    Route::get('main-sub-categories', MainCategorySubCategoriesController::class)->name('main-sub-categories');
    Route::get('categories',\Modules\Marketplace\Http\Controllers\Api\CategoryController::class);
    Route::get('single-category/{id}',[\Modules\Marketplace\Http\Controllers\Api\CategoryController::class,'singleCategory']);
    Route::resource('customer-group',\Modules\Marketplace\Http\Controllers\CustomerGroupController::class);
    Route::get('chat',[\Modules\Marketplace\Http\Controllers\ChatController::class,'index'])->name('chats');

});

Route::prefix('marketplace')->as('marketplace.')->group(function () {
    Route::get('countries/{id}/cities',GetAllCitiesController::class)->name('get-all-cities');
    //auth
    Route::prefix('auth')->group(function () {
        Route::get('signup', [SignupController::class, 'create'])->name('signup');
        Route::post('signup', [SignupController::class, 'store'])->name('signup.store');
    });
});

