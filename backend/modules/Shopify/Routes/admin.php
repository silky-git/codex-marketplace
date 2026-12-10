<?php

use Illuminate\Support\Facades\Route;

/**
 * 'admin' middleware and 'shopify' prefix applied to all routes (including names)
 *
 * @see \App\Providers\Route::register
 */

Route::admin('shopify',function () {
    Route::group(['as' => 'settings.'], function () {
        Route::get('settings', 'Settings@edit')->name('edit');
        Route::post('settings', 'Settings@update')->name('update');
    });

    Route::group(['middleware' => [
        'shopify.customer',
        ],
        'as' => 'sync.'
    ], function () {
        Route::get('sync', 'Sync@send')->name('send');
        Route::get('sync/count', 'Sync@count')->name('count');
        Route::get('sync/sync', 'Sync@sync')->name('sync');
    });

    Route::group(['as' => 'customers.'], function () {
        Route::get('customers/count', 'Customers@count')->name('count');
        Route::get('customers/sync', 'Customers@sync')->name('sync');
        Route::post('customers/sync/{id}', 'Customers@store')->name('store');
    });

    Route::group(['as' => 'orders.'], function () {
        Route::get('orders/count', 'Orders@count')->name('count');
        Route::get('orders/sync', 'Orders@sync')->name('sync');
        Route::post('orders/sync/{id}', 'Orders@store')->name('store');
    });

    Route::group(['as' => 'products.'], function () {
        Route::get('products/count', 'Products@count')->name('count');
        Route::get('products/sync', 'Products@sync')->name('sync');
        Route::post('products/sync/{id}', 'Products@store')->name('store');
    });
});
