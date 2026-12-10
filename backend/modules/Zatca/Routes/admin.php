<?php

use Illuminate\Support\Facades\Route;

/**
 * 'admin' middleware and 'zatca' prefix applied to all routes (including names)
 *
 * @see \App\Providers\Route::register
 */

Route::admin('zatca', function () {
    Route::get('/', 'Main@index');

    Route::get('on-boarding',[\Modules\Zatca\Http\Controllers\ZatcaOnboardingController::class,'index'])->name('on-boarding.index');
    Route::post('on-boarding',[\Modules\Zatca\Http\Controllers\ZatcaOnboardingController::class,'store'])->name('on-boarding.store');



    Route::get('invoices',[\Modules\Zatca\Http\Controllers\ZatcaInvoicesController::class,'index'])->name('invoices.index');

    Route::get('logs',[\Modules\Zatca\Http\Controllers\ZatcaLogs::class,'index'])->name('logs.index');
});
