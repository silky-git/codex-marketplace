<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Purchases\Bills;
use App\Http\Controllers\Api\Common\ImageController;
use App\Http\Controllers\Api\Common\RsaController;
use Modules\Marketplace\Http\Controllers\Api\V2\OrderController;

Route::group(['prefix' => 'auth', 'as' => 'api.', 'middleware' => 'api-language'], function () {
    Route::post('login', 'Auth\Login')->name('login')->middleware('check.device.access');
    Route::post('forgot', 'Auth\Forgot@store')->name('forgot');

    ## Warehouse Auth
    Route::group(['prefix' => 'warehouse', 'controller' => '\Modules\Warehouse\Http\Controllers\Api\Auth'], function () {
        Route::post('login', 'login')->name('warehouse.login');
    });

    Route::post('register/company', 'Auth\RegisterCompany@store')->name('register.company');
});

## Warehouse Guest Routes
Route::group(['prefix' => 'warehouse',  'as' => 'api.', 'middleware' => 'api-language'], function () {
    Route::group(['controller' => '\Modules\Warehouse\Http\Controllers\Api\PasswordReset'], function () {
        Route::post('forgot-password', 'requestPasswordReset')->name('warehouse.forgot-password');
        Route::post('verify-otp', 'verifyOTP')->name('warehouse.verify-otp');
        Route::post('update-forgot-password', 'updatePasswordReset')->name('warehouse.reset-password');
    });
});

Route::group(["prefix" => "images", "as" => "image."], function () {
    Route::get('/{path}', [ImageController::class, 'show'])->where('path', '.*')->name("get");
});

Route::get('sorder/{saleOrderNumber}', [Bills::class, 'markSaleOrderReceived'])->name('api.sorder');

Route::post('rsa-encrypt', [RsaController::class, 'rsaEncrypt']);
Route::post('rsa-decrypt', [RsaController::class, 'rsaDecrypt']);
Route::get('get-public-encryption-key', [RsaController::class, 'getPublicEncryptionKey']);


Route::get('order-tracking/{hashedOrderId}', [OrderController::class, 'trackOrderDetails']);




// Tenant registration API (guest) protected by API key
Route::group(['prefix' => 'auth', 'as' => 'api.', 'middleware' => ['api-language']], function () {
    Route::post('register/tenant', 'Auth\\TenantSignupController@store')
        ->middleware(['ensure.api.token:tenant_signup', 'throttle:tenant_signup'])
        ->name('register.tenant');

        Route::get('generate-api-token', 'Auth\\TenantSignupController@generateApiToken')
        ->middleware(['allow.only.partners.ip'])
        ->name('generate.api.token');
});


