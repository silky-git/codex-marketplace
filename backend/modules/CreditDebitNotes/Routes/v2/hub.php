<?php

use Illuminate\Support\Facades\Route;

Route::hubApi('credit-debit-notes', function () {

Route::get('credit-notes', 'CreditNotesController@index')->name('credit-notes.index');
Route::post('credit-notes', 'CreditNotesController@store')->name('credit-notes.store');
Route::get('credit-notes/{credit_note}', 'CreditNotesController@show')->name('credit-notes.show');
Route::put('credit-notes/{credit_note}', 'CreditNotesController@update')->name('credit-notes.update');
Route::delete('credit-notes/{credit_note}', 'CreditNotesController@destroy')->name('credit-notes.destroy');
Route::patch('credit-notes/{id}/sent', 'CreditNotesController@markSent')->name('credit-notes.sent');
Route::patch('credit-notes/{id}/cancelled', 'CreditNotesController@markCancelled')->name('credit-notes.cancelled');

Route::group(['prefix' => 'settings', 'as' => 'settings.'], function () {
    Route::get('credit-note', 'Settings\CreditNote@show')->name('credit-note.show');
    Route::post('credit-note', 'Settings\CreditNote@update')->name('credit-note.update');
});

});
