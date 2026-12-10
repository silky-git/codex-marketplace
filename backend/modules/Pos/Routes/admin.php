<?php

use Illuminate\Support\Facades\Route;
use Modules\Pos\Http\Controllers\PromotionController;
use Modules\Pos\Http\Controllers\Orders;
use Modules\Pos\Http\Controllers\PendingOrders;
use Modules\Pos\Http\Controllers\RestaurantFloorsController;
use Modules\Pos\Http\Controllers\RestaurantTablesController;

/**
 * 'admin' middleware and 'pos' prefix applied to all routes (including names)
 *
 * @see \App\Providers\Route::register
 */
Route::admin('pos', function () {
    Route::get('cash-register/create', 'Shift@create')->name('cash-register.create');
    Route::group([
        'prefix'    => 'settings',
        'as'        => 'settings.',
    ], function () {
        Route::get('/', 'Settings@edit')->name('edit');
        Route::patch('/', 'Settings@update')->name('update');
    });
});

Route::admin('pos', function () {
    Route::get('pos', 'Main')->name('pos')->middleware('check.device.access');
    Route::get('cash-register/close', 'Shift@close')->name('cash-register.closes');
    Route::get('cash-register/status', 'Shift@should_close')->name('cash-register.close_status');


    Route::post('cash-register', 'Shift@store')->name('cash-register.store');
    Route::get('cash-register/summary', 'Shift@summary')->name('cash-register.summary');
    Route::post('cash-register-close', 'Shift@update')->name('cash-register.close');

    Route::post('/sellreturn', 'SellReturn@getInvoice');
    Route::post('/sellreturn/return', 'SellReturn@createCredit');
    Route::get('/sellreturn/{credit_note}/print', 'SellReturn@print');
    Route::get('/sellreturn/{credit_note}/', 'SellReturn@view');
    Route::post('/sellreturn/{credit_note}/send', 'SellReturn@email');


    Route::get('items', 'Items@index')->name('items.index');
    Route::get('items/barcode', 'Items@getItemByBarcode');
    Route::post('items', 'Items@store')->name('items.store');
    Route::match(['put', 'patch'],'items/{item}', 'Items@update')->name('items.update');
    Route::delete('items/{item}', 'Items@destroy')->name('items.destroy');
    Route::get('customers', 'Customers@index')->name('customers.index');

    Route::get('receipts/{order}', 'OrderReceipts@show')->name('receipts.show');
    Route::get('receipts/{order}/print', 'OrderReceipts@print')->name('receipts.print');
    Route::get('receipts/{order}/pdf', 'OrderReceipts@pdf')->name('receipts.pdf');
    Route::post('receipts/{order}/send', 'OrderReceipts@email')->name('receipts.send');

    Route::post("orders/sendpaylink", "PaytabsController@sendPayLink");
    Route::get("orders/paylink/status/{id}", "PaytabsController@getPaymentStatus");

    Route::post("orders/store-payment/{ORDER_ID}", "Orders@storePayment")->name("orders.store-payment");
    Route::resource('orders', 'Orders');
    Route::get('orders/{order}/status/accepted', 'Orders@makeStatusAccepted')->name('orders.accepted');
    Route::get('orders/{order}/status/finalized', 'Orders@makeStatusFinalized')->name('orders.finalized');
    Route::get('orders/{order}/status/Cancelled', 'Orders@makeStatusCancelled')->name('orders.cancelled');

    Route::resource('categories', 'Categories');
    Route::resource('users', 'Users');

    Route::get('orders/{order}/cancelled', 'Orders@markCancelled')->name('orders.cancelled');
    Route::get('suspends_list', 'Orders@getSuspendsList');



    Route::get('csrf', 'CSRF')->name('csrf');

    Route::get('managers', 'ManagersController');
    Route::post('managers', 'AuthenticateManagersController@authenticate');
    Route::get('managers/should-validate', 'AuthenticateManagersController@shouldValidate');
    Route::get('last-order', [\Modules\Pos\Http\Controllers\OrderReceipts::class,'lastOrder']);

    Route::resource('promotions', 'PromotionController');
    Route::post('orders/import', 'Orders@import')->name('orders.import');
    Route::get('cash-register/shift', 'CashRegister@shift')->name('cash-register.shift');
    Route::group([
        'prefix'    => 'pending-orders',
        'as'        => 'pending-orders.',
    ], function () {
        Route::resource('/', PendingOrders::class);
        Route::get('/show/{order}', [PendingOrders::class, 'showOrder']);
        Route::get('receipts/{order}', [PendingOrders::class, 'getReceipt'])->name('pending-orders.receipt.receipt');
        Route::post('payment', [PendingOrders::class, 'makePayment'])->name('pending-orders.payment.store');
        Route::post('save-as-pending', [PendingOrders::class, 'saveAsPending'])->name('pending-orders.save-as-pending.update');
        Route::delete('/{order}', [PendingOrders::class, 'destroy'])->name('pending-orders.destroy');
    });

    Route::group([
        'prefix'    => 'exhibition',
        'as'        => 'exhibition.',
    ], function () {
        Route::get('/', 'ExhibitionSettings@edit')->name('settings.edit');
        Route::patch('/', 'ExhibitionSettings@update')->name('settings.update');
    });

    Route::group([
        'prefix'    => 'nami',
        'as'        => 'nami.',
    ], function () {
        Route::get('/', 'NamiSettings@edit')->name('settings.edit');
        Route::patch('/', 'NamiSettings@update')->name('settings.update');
    });

    Route::resource('restaurant-floors',RestaurantFloorsController::class)->only(['index','store','show','update','destroy']);

    Route::resource('restaurant-tables',RestaurantTablesController::class)->only(['index','store','show','update','destroy']);

    Route::get('orders-list', [Orders::class , 'ordersList'])->name('orders.list');

    Route::get("/orders/{order_id}/activity-logs",  [Orders::class , 'getOrderActivityLogs'])->name('orders.activity-logs');

    Route::get('customers/{customer_id}/total-orders', 'Customers@getTotalOrders')->name('customers.total-orders');


},['middleware'=>['admin']]); //'location-check'
