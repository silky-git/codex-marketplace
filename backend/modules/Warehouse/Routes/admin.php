<?php

use Illuminate\Support\Facades\Route;
use Modules\Warehouse\Http\Controllers\Zones;

/**
 * 'admin' middleware and 'warehouse' prefix applied to all routes (including names)
 *
 * @see \App\Providers\Route::register
 */

Route::admin('warehouse', function () {

    // Zones
    Route::resource('zones', 'Zones');
    Route::get('{warehouseId}/zones', [Zones::class, 'getWarehouseZones']);
    Route::get('zone/{zoneId}/racks', [Zones::class, 'getZoneRacks']);

    // racks
    Route::resource('racks', 'Racks');

    // Shelves

    Route::group(['prefix' => 'shelves', 'as' => 'shelves.'], function () {
        Route::post('import', 'Shelves@import')->name('import');
        Route::get('export', 'Shelves@export')->name('export');
        Route::get('{shelve}/print-barcode', 'Shelves@printBarcode')->name('print-barcode');
    });
    Route::resource('shelves', 'Shelves');

    Route::get('warehouses/{warehouseId}/shelves', 'BinLocation@getShelvesByWarehouse');

    // Bin Locations
    Route::group(['prefix' => 'bin-locations', 'as' => 'bin-locations.'], function () {
        Route::post('import', 'BinLocation@import')->name('import');
        Route::get('export', 'BinLocation@export')->name('export');
        Route::get('{binLocation}/print-barcode', 'BinLocation@printBarcode')->name('print-barcode');
    });
    Route::resource('bin-locations', 'BinLocation');

    // Bin Location Inventory Items
    Route::group(['prefix' => 'items-bin-locations'], function () {
        Route::get('/item/{item}', 'BinLocationInventoryItems@show')->name('items-bin-locations.show');
        Route::post('/update', 'BinLocationInventoryItems@update')->name('items-bin-locations.update');
    });

    // Fulfilments
    Route::group(['prefix' => 'fulfillment', 'as' => 'fulfillment.'], function () {
        Route::get('/export', 'Fulfillment@export')->name('export');
        Route::get('/', 'Fulfillment@index')->name('index');
        Route::get('/direct-option/create/{document}', 'Fulfillment@createDirectOption')->name('create.direct-option');
        Route::post('/direct-option/store', 'Fulfillment@storeDirectFulfillment')->name('store.direct-option');
        Route::get('/{fulfillment}', 'Fulfillment@show')->name('show');
        Route::post('/store', 'Fulfillment@store')->name('store');
        Route::get('pending/{fulfillment}', 'Fulfillment@showPending')->name('showPending');
        Route::patch('pending/{fulfillment}', 'Fulfillment@updatePending')->name('updatePending');
        Route::get('picking/{fulfillment}', 'Fulfillment@showPicking')->name('showPicking');
        Route::get('status/{fulfillment}/{status}', 'Fulfillment@proceedToAction')->name('proceedToAction');
        Route::patch('picking/{fulfillment}/updatePicking', 'Fulfillment@updatePicking')->name('updatePicking');
        Route::get('packing/{fulfillment}', 'Fulfillment@showPacking')->name('showPacking');
        Route::patch('packing/{fulfillment}/updatePacking', 'Fulfillment@updatePacking')->name('updatePacking');
        Route::get('shipping/{fulfillment}', 'Fulfillment@showShipping')->name('showShipping');
        Route::patch('shipping/{fulfillment}/updateShipping', 'Fulfillment@updateShipping')->name('updateShipping');
        Route::get('print/{fulfillment}/picklist', 'Fulfillment@printPicklist')->name('printPicklist');
        Route::get('print/{fulfillment}/packingSlip', 'Fulfillment@printPackingSlip')->name('printPackingSlip');
    });
});
