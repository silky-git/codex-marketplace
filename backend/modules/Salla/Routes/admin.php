<?php

use Illuminate\Support\Facades\Route;
use Modules\Salla\Http\Controllers\SallaController;

/**
 * 'admin' middleware and 'salla' prefix applied to all routes (including names)
 *
 * @see \App\Providers\Route::register
 */


Route::post('salla/redirect', 'Modules\Salla\Http\Controllers\SallaController@sallaRedirect');

Route::get('salla/auth/token', 'Modules\Salla\Http\Controllers\SallaController@sallaAuth')->name('auth.token');

Route::admin('salla', function () {
    Route::get('settings', 'Settings@edit')->name('settings.edit');

    Route::patch('settings', 'Settings@update')->name('settings.update');

    Route::post('settings/orders', 'Settings@storeOrders')->name('settings.store.orders');

    Route::post('settings/products', 'Settings@storeProducts')->name('settings.store.products');

    Route::post('auth', 'SallaController@sallaAuth')->name('auth');
});
