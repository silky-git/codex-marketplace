<?php

use Illuminate\Support\Facades\Route;

/**
 * 'common' middleware applied to all routes
 *
 * @see \App\Providers\Route::mapCommonRoutes
 */

Route::group(['middleware' => 'auth'], function () {
    Route::group(['prefix' => 'auth'], function () {
        Route::get('2fa', 'Auth\UsersCode@index')->name('2fa.index');
        Route::post('2fa', 'Auth\UsersCode@store')->name('2fa.post');
        Route::get('2fa/reset', 'Auth\UsersCode@resend')->name('2fa.resend');
    });
    Route::group(['as' => 'uploads.', 'prefix' => 'uploads'], function () {
        Route::get('{id}', 'Common\Uploads@get')->name('get');
        Route::get('{id}/show', 'Common\Uploads@show')->name('show');
        Route::get('{id}/download', 'Common\Uploads@download')->name('download');
    });

    Route::group(['middleware' => ['permission:read-admin-panel','2fa']], function () {
        Route::group(['middleware' => ['menu.admin']], function () {
            Route::get('/', 'Common\Dashboards@show')->name('dashboard');
        });

        Route::get('wizard', 'Wizard\Companies@edit')->name('wizard.edit');
    });

    Route::group(['middleware' => ['menu.portal', 'permission:read-client-portal','2fa']], function () {
        Route::get('portal', 'Portal\Dashboard@index')->name('portal.dashboard');
    });
});
