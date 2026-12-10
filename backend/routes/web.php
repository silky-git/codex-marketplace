<?php

use Illuminate\Support\Facades\Route;


Route::post('/language/update', [\App\Http\Controllers\Auth\Users::class, 'updateLanguage'])
    ->name('language.update')
    ->middleware(['web', 'auth']);

Route::group(['prefix' => 'country'], function () {
    Route::get('all', \App\Http\Controllers\CountryController::class)->name('countries');
    Route::get('cities/{id}', [\App\Http\Controllers\CountryController::class, 'countryCities'])->name('country-city');
});


//create error route
Route::get('error', function () {
    abort(500,);
});



