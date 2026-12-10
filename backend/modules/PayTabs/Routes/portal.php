<?php

use Illuminate\Support\Facades\Route;

/**
 * 'portal' middleware and 'portal/pay-tabs' prefix applied to all routes (including names)
 *
 * @see \App\Providers\Route::register
 */

Route::portal('pay-tabs', function () {
    // Route::get('invoices/{invoice}', 'Main@show')->name('invoices.show');
    // Route::post('invoices/{invoice}/confirm', 'Main@confirm')->name('invoices.confirm');
});
