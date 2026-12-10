<?php

use Illuminate\Support\Facades\Route;


Route::hubApi('warehouse', function () {

    Route::get('fulfillment', 'FulfillmentController@index')->name('fulfillments.index');
    Route::get('fulfillment/{id}', 'FulfillmentController@show')->name('fulfillments.show');
    Route::get('fulfillment/{fulfillment_id}/picklist', 'FulfillmentController@getFulfillmentPicklist')->name('fulfillments.picklist');
    Route::post('fulfillment/{fulfillment_id}/assign', 'FulfillmentController@assignFulfillmentToUser')->name('fulfillments.assign');
    Route::get('fulfillments/picking-waiting', 'FulfillmentController@pickingAndWaiting')->name('fulfillments.picking-waiting');
    Route::post('fulfillment/{fulfillment_id}/packing/start', 'FulfillmentController@startPackingFulfillment')->name('fulfillments.packing.start');
    Route::post('fulfillment/{fulfillment_id}/packing/submit', 'FulfillmentController@submitPackingFulfillment')->name('fulfillments.packing.submit');
    Route::post('fulfillment/{fulfillment_id}/packing/finish', 'FulfillmentController@finishPackingFulfillment')->name('fulfillments.packing.finish');
    Route::post('fulfillment/{fulfillment_id}/picking/start', 'FulfillmentController@startPickingFulfillment')->name('fulfillments.picking.start');
    Route::post('fulfillment/{fulfillment_id}/shipping/start', 'FulfillmentController@startShippingFulfillment')->name('fulfillments.shipping.start');
    Route::post('fulfillment/{fulfillment_id}/status/picking', 'FulfillmentController@statusToPicking')->name('fulfillments.status.picking');
    Route::post('fulfillments/status/batch-update', 'FulfillmentController@batchStatusUpdate')->name('fulfillments.status.batch-update');
    Route::post('fulfillment/item/increment-quantity', 'FulfillmentController@incrementItemQuantity')->name('fulfillments.item.increment');
    Route::get('fulfillment/{fulfillment_id}/pack-list', 'FulfillmentController@getPackList')->name('fulfillments.pack-list');
    Route::get('fulfillment/{fulfillment_id}/packing/items', 'FulfillmentController@packFulfillmentItems')->name('fulfillments.packing.items');

});