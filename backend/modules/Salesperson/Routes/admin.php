<?php

use Illuminate\Support\Facades\Route;

/**
 * 'admin' middleware and 'salesperson' prefix applied to all routes (including names)
 *
 * @see \App\Providers\Route::register
 */

Route::admin('salesperson', function () {
    Route::group(['prefix' => 'settings', 'as' => 'settings.'], function () {
        Route::get('/', 'Settings@edit')->name('edit');
        Route::post('/', 'Settings@update')->name('update');
    });
});
