<?php

use Illuminate\Support\Facades\Route;


Route::signed('pay-tabs', function () {

    //get signed url for paylink custom
    Route::get('getSignedUrl/{order_id}', 'Main@getSignedUrl')->name('get-signed-url');
});
