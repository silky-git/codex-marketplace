<?php

use Illuminate\Support\Facades\Route;
use Modules\Inventory\Http\Controllers\Api\ItemGroupsController;

/**
 * 'api' middleware and 'inventory' prefix applied to all routes (including names)
 *
 * @see \App\Providers\Route::register
 */


Route::api('inventory', function () {
    Route::group(['middleware' => 'check.device.access'], function () {

        Route::resource("items", "ProductController");
        Route::resource('items-group', ItemGroupsController::class);

        Route::get("item/{item_id}/quantity", "ProductController@getStockQuantity");

        Route::get("warehouses", "WarehouseController@index");

        Route::get('tax', \Modules\Inventory\Http\Controllers\Api\TaxController::class);
        Route::get('units', \Modules\Inventory\Http\Controllers\Api\UnitController::class);
    });
});



/* The code `Route::group(['prefix' => 'v2'], function () { ... })` is creating a route group with a
prefix of 'v2'. This means that all routes defined within this group will have the prefix 'v2' added
to their URL. */
Route::apiV2('inventory', function () {
    Route::resource("items", ProductController::class)->except(['show']);
    Route::get("item/{item}", "ProductController@show")->name('items.show');
});
