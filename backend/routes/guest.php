<?php

use Illuminate\Support\Facades\Route;

/**
 * 'guest' middleware applied to all routes
 *
 * @see \App\Providers\Route::mapGuestRoutes
 * @see \modules\PaypalStandard\Routes\guest.php for module example
 */

Route::group(['prefix' => 'auth'], function () {
    Route::post('acc/login', 'Auth\Login@accLogin')->name('acc-login');

    Route::get('login-admin', 'Auth\SuperAdmin\Login@show')->name('adminLogin');
    Route::post('login-admin', 'Auth\SuperAdmin\Login@login')->name('adminLogin');

    Route::get('login', 'Auth\Login@create')->name('login');
    Route::post('login', 'Auth\Login@store')->name('login.store');
    Route::post('change-language', 'Auth\Login@setLocale')->name('login.setLocale');

    Route::get('forgot', 'Auth\Forgot@create')->name('forgot');
    Route::post('forgot', 'Auth\Forgot@store')->name('forgot.store');

    //Route::get('reset', 'Auth\Reset@create');
    Route::get('reset/{token}', 'Auth\Reset@create')->name('reset');
    Route::post('reset', 'Auth\Reset@store')->name('reset.store');

    Route::get('register/{token}', 'Auth\Register@create')->name('register');
    Route::post('register', 'Auth\Register@store')->name('register.store');

    Route::get('signup', 'Auth\SignupController@create')->name('signup');
    Route::post('signup', 'Auth\SignupController@store')->name('signup.store');
    Route::get('user-verify/{token}', 'Auth\SignupController@verfyMail')->name('user.verify');

    Route::view('verify_email', 'auth.register.verify-email')->name('user.verify.email');

    Route::view('hewar/login', 'operator.auth.login.create')->name('operator.login');
    Route::view('hewar', 'operator.auth.login.create')->name('operator.login');

});

Route::get('/', function () {
    return redirect()->route('login');
});



Route::prefix('paytabs')->group(function () {
    Route::post('/success', function () {
        return view('paytabs.success');
    })->name('paytabs.success')->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class]);
});


Route::group(['prefix' => 'kpi'], function () {

    Route::get('login', 'Kpi\Auth\Login@show')->name('kpi.login.create');
    Route::post('store', 'Kpi\Auth\Login@store')->name('kpi.login.store');

    Route::get('forgot', 'Kpi\Auth\Forgot@create')->name('kpi.forgot');
    Route::post('forgot', 'Kpi\Auth\Forgot@store')->name('kpi.forgot.store');

    Route::get('reset/{token}', 'Kpi\Auth\Reset@create')->name('kpi.reset');
    Route::post('reset/store', 'Kpi\Auth\Reset@store')->name('kpi.reset.store');
});



use App\Http\Controllers\SSLCertificateController;

Route::group(['prefix' => 'ssl'], function () {
    Route::get('public-key', [SSLCertificateController::class, 'getPublicKey']);
});

Route::get('token-login',[\Modules\Marketplace\Http\Controllers\Api\V2\VendorHubController::class, 'vendorHubLogin']);