<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\VerifyCsrfToken;

/**
 * 'admin' middleware and 'pay-tabs' prefix applied to all routes (including names)
 *
 * @see \App\Providers\Route::register
 */

Route::admin('pay-tabs', function () {
    Route::get('main/{order_id}', 'Main@show')->name('show');

    Route::group([
        'prefix'    => 'settings',
        'as'        => 'settings.',
    ], function () {
        Route::get('/', 'Settings@edit')->name('edit');
        Route::patch('/', 'Settings@update')->name('update');
    });
});
