<?php

use Illuminate\Support\Facades\Route;

Route::hubApi('inventory', function () {

    Route::get('items/creation-data', 'ItemsController@creationData');
    Route::get('items', 'ItemsController@index')->name('items.index');
    Route::post('items', 'ItemsController@store')->name('items.store');
    Route::get('items/{id}', 'ItemsController@show')->name('items.show');
    Route::put('items/{id}', 'ItemsController@update')->name('items.update');
    Route::delete('items/{id}', 'ItemsController@destroy')->name('items.destroy');
    Route::post('items/import', 'ItemsController@import')->name('items.import');


    Route::get('warehouses', 'WarehousesController@index')->name('warehouses.index');
    Route::post('warehouses', 'WarehousesController@store')->name('warehouses.store');
    Route::get('warehouses/{id}', 'WarehousesController@show')->name('warehouses.show');
    Route::put('warehouses/{id}', 'WarehousesController@update')->name('warehouses.update');
    Route::delete('warehouses/{id}', 'WarehousesController@destroy')->name('warehouses.destroy');


});


