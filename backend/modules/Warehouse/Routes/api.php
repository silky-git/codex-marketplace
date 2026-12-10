<?php

use Illuminate\Support\Facades\Route;
use Modules\Warehouse\Http\Controllers\Api\Auth;
use Modules\Warehouse\Http\Controllers\Api\Warehouse;
use Modules\Warehouse\Http\Controllers\Api\Bills as BillsController;
use Modules\Warehouse\Http\Controllers\Api\PutAway as PutAwayController;
use Modules\Warehouse\Http\Controllers\Api\Fulfillment as FulfillmentController;
use Modules\Warehouse\Http\Controllers\Api\Auth as AuthContoller;
use Modules\Warehouse\Http\Controllers\Api\Warehouse as WarehouseController;
use Modules\Warehouse\Http\Controllers\Api\User as UserController;

/**
 * 'api' middleware and 'warehouse' prefix applied to all routes (including names)
 *
 * @see \App\Providers\Route::register
 */
Route::api('warehouse', function () {

    Route::group(['controller' => UserController::class], function () {
        ## Get Loggedin User
        Route::get('/user', 'user');

        ## Languages and Localization
        Route::get('/allowed-languages', 'allowedLanguages');
        Route::post('/locale', 'updateLocale');

        ## Update Password
        Route::post('/update-password', 'updatePassword');
    });

    Route::group(['controller' => WarehouseController::class], function () {

        ## Get Permitted user warehouses 
        Route::get('/warehouses', 'index');
    });

    ## Logout
    Route::get('/logout', [AuthContoller::class, 'logout']);

    Route::group(['controller' => PutAwayController::class], function () {
        Route::get('/item-scan/{item_barcode}', 'scanItem');
        Route::post('/item/assign-to-bin', 'assignItemToBinLocation');
        Route::delete('/item/unassign-bin', 'unassignBinFromItem');
    });

    ## Alll Bills Routes
    Route::group(['controller' => BillsController::class], function(){
        Route::get('/bill/{bill_id}', 'show');
        Route::get('/bills', 'index');
        Route::get('/bill/mark-as-recieved/{bill_id}', 'markReceived');
    });

    ## Fulfillments
    Route::group(['controller' => FulfillmentController::class], function () {
        Route::get('/fulfillment/{id}', 'show');
        Route::get('/fulfillment/picklist/{fulfillment_id}', 'getFulfillmentPicklist');
        Route::post('/assign-fulfillment-to-current-user/{fulfillment_id}', 'assignFulfillmentToUser');
        Route::get('/fulfillments', 'index');
        Route::get('/fulfillments/pickingAndWaiting', 'pickingAndWaiting');
        Route::post('/fulfillment-packing/start/{fulfillment_id}', 'startPackingFulfillment');
        Route::post('/fulfillment-packing/submit/{fulfillment_id}', 'submitPackingFulfillment');
        Route::post('/fulfillment-packing/finish/{fulfillment_id}', 'finishPackingFulfillment');
        Route::post('/fulfillment-picking/start/{fulfillment_id}', 'startPickingFulfillment');
        Route::post('/fulfillment-shipping/start/{fulfillment_id}', 'startShippingFulfillment');
        Route::post('/fulfillments/status/picking/{fulfillment_id}', 'statusToPicking');
        Route::post('/fulfillments/batch-status-update', 'batchStatusUpdate');
        Route::post('/fulfillment/item/increment-quantity', 'incrementItemQuantity');
        Route::get('/fulfillment/pack-list/{fulfillment_id}', 'getPackList');
        Route::get('/fulfillment-packing/items/{fulfillment_id}', 'packFulfillmentItems');
    });
});
