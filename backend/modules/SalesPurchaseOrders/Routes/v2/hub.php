<?php

use Illuminate\Support\Facades\Route;

Route::hubApi('sales-purchase-orders', function () {

    Route::get('sales-orders', 'SalesOrdersController@index')->name('sales-orders.index');
    Route::post('sales-orders', 'SalesOrdersController@store')->name('sales-orders.store');
    Route::get('sales-orders/{id}', 'SalesOrdersController@show')->name('sales-orders.show');
    Route::put('sales-orders/{id}', 'SalesOrdersController@update')->name('sales-orders.update');
    Route::delete('sales-orders/{id}', 'SalesOrdersController@destroy')->name('sales-orders.destroy');
    Route::get('sales-orders/{id}/convert-to-invoice', 'SalesOrdersController@convertToInvoice')->name('sales-orders.convert-to-invoice');
    Route::get('sales-orders/{id}/convert-to-purchase-order', 'SalesOrdersController@convertToPurchaseOrder')->name('sales-orders.convert-to-purchase-order');
    Route::get('get-sales-orders', 'SalesOrdersController@getSalesOrders')->name('sales-orders.get-sales-order');
    Route::get('sales-orders/{id}/mark-sent', 'SalesOrdersController@markSent')->name('sales-orders.mark-sent');
    Route::get('sales-orders/{id}/mark-confirmed', 'SalesOrdersController@markConfirmed')->name('sales-orders.mark-confirmed');
    Route::get('sales-orders/{id}/mark-cancelled', 'SalesOrdersController@markCancelled')->name('sales-orders.mark-cancelled');


    Route::group(['prefix' => 'settings', 'as' => 'settings.'], function () {
        Route::get('sales-orders', 'Settings\SalesOrder@show')->name('sales-orders.show');
        Route::post('sales-orders', 'Settings\SalesOrder@update')->name('sales-orders.update');
    });

    // ===================== PURCHASE ORDERS ===========================
    // PURCHASE ORDERS CRUD
    Route::get('purchase-orders', 'PurchaseOrdersController@index')->name('purchase-orders.index');
    Route::post('purchase-orders', 'PurchaseOrdersController@store')->name('purchase-orders.store');
    Route::get('purchase-orders/{purchaseOrder}', 'PurchaseOrdersController@show')->name('purchase-orders.show');
    Route::put('purchase-orders/{purchaseOrder}', 'PurchaseOrdersController@update')->name('purchase-orders.update');
    Route::delete('purchase-orders/{purchaseOrder}', 'PurchaseOrdersController@destroy')->name('purchase-orders.destroy');

    // STATUS ACTIONS
    Route::get('purchase-orders/{purchaseOrder}/mark-sent', 'PurchaseOrdersController@markSent')->name('purchase-orders.mark-sent');
    Route::get('purchase-orders/{purchaseOrder}/mark-issued', 'PurchaseOrdersController@markIssued')->name('purchase-orders.mark-issued');
    Route::get('purchase-orders/{purchaseOrder}/mark-cancelled', 'PurchaseOrdersController@markCancelled')->name('purchase-orders.mark-cancelled');

    // CONVERSIONS
    Route::get('purchase-orders/{purchaseOrder}/convert-to-bill', 'PurchaseOrdersController@convertToBill')->name('purchase-orders.convert-to-bill');

    // COMMUNICATION
    Route::post('purchase-orders/{purchaseOrder}/email', 'PurchaseOrdersController@emailPurchaseOrder')->name('purchase-orders.email');

    // DUPLICATE
    Route::post('purchase-orders/{purchaseOrder}/duplicate', 'PurchaseOrdersController@duplicate')->name('purchase-orders.duplicate');

    // IMPORT / EXPORT
    Route::post('purchase-orders/import', 'PurchaseOrdersController@import')->name('purchase-orders.import');
    Route::get('purchase-orders/export', 'PurchaseOrdersController@export')->name('purchase-orders.export');

    // PRINT / PDF
    Route::get('purchase-orders/{purchaseOrder}/print', 'PurchaseOrdersController@printPurchaseOrder')->name('purchase-orders.print');
    Route::get('purchase-orders/{purchaseOrder}/pdf', 'PurchaseOrdersController@pdfPurchaseOrder')->name('purchase-orders.pdf');


    Route::group(['prefix' => 'settings', 'as' => 'settings.'], function () {
        Route::get('purchase-orders', 'Settings\PurchaseOrder@show')->name('purchase-orders.show');
        Route::post('purchase-orders', 'Settings\PurchaseOrder@update')->name('purchase-orders.update');
    });

});
