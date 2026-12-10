<?php

use Illuminate\Support\Facades\Route;
use Modules\Pos\Http\Controllers\Api\DeliverectController;
use Modules\Pos\Http\Controllers\Api\RestaurantFloorsController;
use Modules\Pos\Http\Controllers\Api\RestaurantTableReservationController;
use Modules\Pos\Http\Controllers\Api\RestaurantTablesController;

/**
 * 'api' middleware and 'pos' prefix applied to all routes (including names)
 *
 * @see \App\Providers\Route::register
 */


Route::group(['middleware' => 'api-language'], function () {

    Route::api('pos', function () {
        Route::group(['middleware' => 'location-check','middleware' => 'check.device.access'], function () {

            Route::post("orders/store-payment/{ORDER_ID}", "OrderController@storePayment");
            Route::apiResource("orders", "OrderController");
            Route::post("orders/import", "OrderController@import")->name("orders.import");
            Route::post("sendPayLink", "OrderController@sendPayLink")->name("sendPayLink");

            //sell returns
            Route::apiResource("sell-return", "SellReturnController")->only(["show", "store"]);
            Route::get('/orders/return/{ORDER_ID}', 'SellReturnController@show');
            Route::post('/orders/return', 'SellReturnController@store');

            Route::get('/order/last', 'OrderController@lastOrder')->name("last-order");

            Route::apiResource("settings", "Settings")->only(["index"]);
            Route::put("/settings", "Settings@update")->name("settings.update");

            Route::apiResource("suspend", "OrderSuspends")->only(["index", "show", "store", "destroy"]);

            Route::apiResource("receipts", "OrderReceiptsController")->only(['show']);
            Route::get('/receipts/base64/{receipt}', 'OrderReceiptsController@showBase64');
            Route::get('/receipts/detailed/{receipt}', 'OrderReceiptsController@getDetailed');
            Route::apiResource("shift", "ShiftController")->only(['index', 'store', 'update']);

            Route::apiResource("settings", "Settings")->only(["index"]);
            Route::put("/settings", "Settings@update")->name("settings.update");

            //import pos suspend orders
            Route::post("/orders/suspend/import", "OrderSuspends@import")->name('orders.suspend.import');
            Route::get("/orders/{order_id}/activity-logs", "OrderController@getOrderActivityLogs")->name('orders.activity-logs');
            Route::post("orders/{ORDER_ID}/add-item", "OrderController@addOrderItem");
        });

        Route::apiResource('restaurant-floors', RestaurantFloorsController::class);
        Route::get("/restaurant-tables/{tableId}/available-time-slots", [RestaurantTablesController::class, "availableSlots"])->name('tables.available-slots');
        Route::post("/restaurant-tables/create-reservation", [RestaurantTablesController::class, "createReservation"])->name('tables.create-reservation');
        Route::apiResource('restaurant-tables', RestaurantTablesController::class);
        Route::apiResource("reservation-requests", RestaurantTableReservationController::class);
    });
});

Route::post("/{ENCRYPTED_TENANT_ID}/deliverect-order", [DeliverectController::class, "orderWebhook"])->name("deliverect-order");
Route::get("/{ENCRYPTED_TENANT_ID}/deliverect-sync-products", [DeliverectController::class, "syncProductsToDeliverect"])->name("deliverect-sync-products");
Route::post("/{ENCRYPTED_TENANT_ID}/deliverect-register-pos", [DeliverectController::class, "registerPos"])->name("deliverect-register-pos");
