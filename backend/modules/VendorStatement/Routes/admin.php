<?php

use Illuminate\Support\Facades\Route;

Route::admin('vendor-statement', function () {
    Route::resource('statement','Statement')->only(['show', 'update',]);
    Route::get('statement/print/{vendor}', 'Statement@printStatement')->name('print');
    Route::get('statement/pdf/{vendor}', 'Statement@pdfStatement')->name('pdf');
    Route::get('statement/email/{vendor}', 'Statement@emailStatement')->name('email');
});
