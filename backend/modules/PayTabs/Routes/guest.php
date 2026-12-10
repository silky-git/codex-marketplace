<?php

use Illuminate\Support\Facades\Route;


//route group for pay-tabs module
Route::group([
    'namespace' => 'Modules\PayTabs\Http\Controllers',
    'middleware' => 'web',
    'prefix' => 'pay-tabs',
    'as' => 'pay-tabs.',
], function () {
    Route::post('payment-recived', 'Main@paymentRecived')->name('payment-recived')->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class]);;
});
