<?php

use Illuminate\Support\Facades\Route;


Route::hubApi('estimates', function () {

    Route::get('quotations', 'QuotationsController@index')->name('quotations.index');
    Route::post('quotations', 'QuotationsController@store')->name('quotations.store');
    Route::get('quotations/{id}', 'QuotationsController@show')->name('quotations.show');
    Route::put('quotations/{id}', 'QuotationsController@update')->name('quotations.update');
    Route::delete('quotations/{id}', 'QuotationsController@destroy')->name('quotations.destroy');
    Route::get('quotations/{id}/convert-to-invoice', 'QuotationsController@convertToInvoice')->name('quotations.convert-to-invoice');
    Route::get('quotations/{id}/convert-to-sales-order', 'QuotationsController@convertToSalesOrder')->name('quotations.convert-to-sales-order');
    Route::get('quotations/{id}/mark-sent', 'QuotationsController@markSent')->name('quotations.mark-sent');
    Route::get('quotations/{id}/mark-approved', 'QuotationsController@markApproved')->name('quotations.mark-approved');
    Route::get('quotations/{id}/mark-refused', 'QuotationsController@markRefused')->name('quotations.mark-refused');


    Route::group(['prefix' => 'settings', 'as' => 'settings.'], function () {
        Route::get('quotations', 'Settings\Quotation@show')->name('quotations.show');
        Route::post('quotations', 'Settings\Quotation@update')->name('quotations.update');
    });
});
