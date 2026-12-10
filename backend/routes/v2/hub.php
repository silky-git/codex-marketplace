<?php

use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => '{company_id}/api/v2/hub',
    'as' => 'api.v2.hub.',
    'namespace' => 'Api\Hub\V2',
    'middleware' => config('api.middleware'),
], function () {

    Route::group(['prefix' => 'settings', 'as' => 'settings.', 'namespace' => 'Settings'], function () {
        Route::get('invoice', 'Invoice@show')->name('invoice.show');
        Route::post('invoice', 'Invoice@update')->name('invoice.update');
    });

    Route::group(['prefix' => 'sales/invoices', 'as' => 'sales.'], function () {
        Route::get('', 'InvoiceController@index')->name('invoices.index');
        Route::post('', 'InvoiceController@store')->name('invoices.store');
        Route::get('{id}', 'InvoiceController@show')->name('invoices.show');
        Route::put('{id}', 'InvoiceController@update')->name('invoices.update');
        Route::delete('{id}', 'InvoiceController@destroy')->name('invoices.destroy');
        Route::patch('{id}/sent', 'InvoiceController@markSent')->name('invoices.sent');
        Route::patch('{id}/cancelled', 'InvoiceController@markCancelled')->name('invoices.cancelled');
    });

    Route::group(['prefix' => 'sales/customers', 'as' => 'sales.'], function () {
        Route::get('', 'CustomerController@index')->name('customers.index');
        Route::post('', 'CustomerController@store')->name('customers.store');
        Route::get('{id}', 'CustomerController@show')->name('customers.show');
        Route::put('{customer}', 'CustomerController@update')->name('customers.update');
        Route::delete('{customer}', 'CustomerController@destroy')->name('customers.destroy');
        Route::patch('{customer}/enable', 'CustomerController@enable')->name('customers.enable');
        Route::patch('{customer}/disable', 'CustomerController@disable')->name('customers.disable');
        Route::get('{customer}/create-invoice', 'CustomerController@createInvoice')->name('customers.create-invoice');
        Route::get('{customer}/create-income', 'CustomerController@createIncome')->name('customers.create-income');
    });


    Route::group(['prefix' => 'purchases', 'as' => 'purchases.'], function () {
        //========= Bills ============
        // BILLS CRUD
        Route::get('bills', 'BillsController@index')->name('bills.index');
        Route::post('bills', 'BillsController@store')->name('bills.store');
        Route::get('bills/{bill}', 'BillsController@show')->name('bills.show');
        Route::put('bills/{bill}', 'BillsController@update')->name('bills.update');
        Route::delete('bills/{bill}', 'BillsController@destroy')->name('bills.destroy');
        // DUPLICATE
        Route::post('bills/{bill}/duplicate', 'BillsController@duplicate')->name('bills.duplicate');
        // IMPORT / EXPORT
        Route::post('bills/import', 'BillsController@import')->name('bills.import');
        Route::get('bills/export', 'BillsController@export')->name('bills.export');
        // STATUS ACTIONS
        Route::post('bills/{bill}/mark-received', 'BillsController@markReceived')->name('bills.mark-received');
        Route::post('bills/{bill}/mark-cancelled', 'BillsController@markCancelled')->name('bills.mark-cancelled');
        // PRINT / PDF
        Route::get('bills/{bill}/print', 'BillsController@printBill')->name('bills.print');
        Route::get('bills/{bill}/pdf', 'BillsController@pdfBill')->name('bills.pdf');
        // SPECIAL BUSINESS LOGIC
        Route::post('bills/mark-sale-order-received/{saleOrderNumber}', 'BillsController@markSaleOrderReceived')->name('bills.mark-sale-order-received');


        Route::group(['prefix' => 'settings', 'as' => 'settings.', 'namespace' => 'Settings'], function () {
        Route::get('bills', 'Bill@show')->name('bills.show');
        Route::post('bills', 'Bill@update')->name('bills.update');
    });

        //========= Vendors ============
        // VENDORS CRUD
        Route::get('vendors', 'VendorsController@index')->name('vendors.index');
        Route::post('vendors', 'VendorsController@store')->name('vendors.store');
        Route::get('vendors/{vendor}', 'VendorsController@show')->name('vendors.show');
        Route::put('vendors/{vendor}', 'VendorsController@update')->name('vendors.update');
        Route::delete('vendors/{vendor}', 'VendorsController@destroy')->name('vendors.destroy');
        // DUPLICATE
        Route::post('vendors/{vendor}/duplicate', 'VendorsController@duplicate')->name('vendors.duplicate');
        // IMPORT / EXPORT
        Route::post('vendors/import', 'VendorsController@import')->name('vendors.import');
        Route::get('vendors/export', 'VendorsController@export')->name('vendors.export');
        // ENABLE / DISABLE
        Route::post('vendors/{vendor}/enable', 'VendorsController@enable')->name('vendors.enable');
        Route::post('vendors/{vendor}/disable', 'VendorsController@disable')->name('vendors.disable');
        // RELATED ACTIONS
        Route::get('vendors/{vendor}/create-bill', 'VendorsController@createBill')->name('vendors.create-bill');
        Route::get('vendors/{vendor}/create-expense', 'VendorsController@createExpense')->name('vendors.create-expense');
        // SEND INVITATION
        Route::post('vendors/{id}/send-invitation', 'VendorsController@sendInvitation')->name('vendors.send-invitation');


    });

        //Zatca

        Route::group([
            'prefix' => 'zatca',
            'as' => 'zatca.',
            'namespace' => '\Modules\Zatca\Http\Controllers\Api\Hub\V2'
        ], function () {

            Route::group(['prefix' => 'settings', 'as' => 'settings.'], function () {
                Route::get('zatca', 'Settings\Zatca@show')->name('zatca.show');
                Route::post('zatca', 'Settings\Zatca@update')->name('zatca.update');
            });

        });

});
