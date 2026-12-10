<?php

use Illuminate\Support\Facades\Route;

/**
 * 'admin' middleware and 'cost-centers' prefix applied to all routes (including names)
 *
 * @see \App\Providers\Route::register
 */

Route::admin('cost-centers', function () {
    Route::resource('cost-centers', 'Main');

    Route::get("search", "Main@search")->name("search");

    Route::get("export", "Main@export")->name("export");
    Route::post("import", "Main@import")->name("import");
});
