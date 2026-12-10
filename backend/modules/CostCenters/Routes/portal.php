<?php

use Illuminate\Support\Facades\Route;

/**
 * 'portal' middleware and 'portal/cost-centers' prefix applied to all routes (including names)
 *
 * @see \App\Providers\Route::register
 */

Route::portal('cost-centers', function () {
    // Route::get('invoices/{invoice}', 'Main@show')->name('invoices.show');
    // Route::post('invoices/{invoice}/confirm', 'Main@confirm')->name('invoices.confirm');
});
