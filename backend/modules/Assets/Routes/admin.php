<?php

use Illuminate\Support\Facades\Route;

/**
 * 'admin' middleware and 'assets' prefix applied to all routes (including names)
 *
 * @see \App\Providers\Route::register
 */

Route::admin('assets', function () {
    Route::get('employees', 'Employees@index')->name('employees.index');

    Route::resource('assets', 'Assets')->middleware(['date.format', 'dropzone']);
    Route::group(['prefix' => 'assets', 'as' => 'assets.'], function () {
        Route::get('{asset}/duplicate', 'Assets@duplicate')->name('duplicate');
        Route::get('export', 'Assets@export')->name('export');
        Route::get('{asset}/preview', 'Assets@preview')->name('preview');
        Route::get('{asset}/print', 'Assets@print')->name('print');
    });



    Route::group(['prefix' => 'allotments', 'as' => 'allotments.'], function () {
        Route::get('{allotment}/print', 'Allotments@printAllotment')->name('print');
        Route::get('{allotment}/pdf', 'Allotments@pdfAllotment')->name('pdf');
    });

    Route::group(['prefix' => 'modals', 'as' => 'modals.'], function () {
        Route::get('{asset}/allotments/create/{employee?}', 'Modals\Allotments@create')->name('asset.allotments.create');
        Route::get('allotments/{allotment}/prepare-notice', 'Modals\Allotments@prepareNotice')->name('allotments.prepare-notice');
        Route::post('allotments/{allotment}/send-notice', 'Modals\Allotments@sendNotice')->name('allotments.send-notice');
        Route::resource('allotments', 'Modals\Allotments')->middleware(['date.format']);

        Route::get('assets/{employee}/create', 'Modals\Assets@create')->name('asset.create');
        Route::delete('assets/{employee}/destroy/{asset}', 'Modals\Assets@destroy')->name('asset.destroy');
        Route::post('assets', 'Modals\Assets@store')->name('asset.store');
    });

    Route::get('bills', 'Bills@index')->name('bills.index');
    Route::get('get_bills/{bill?}', 'Bills@show')->name('bills.show');
});
