<?php

use Illuminate\Support\Facades\Route;


/**
 * 'admin' middleware applied to all routes
 *
 * @see \App\Providers\Route::mapAdminRoutes
 * @see \modules\OfflinePayments\Routes\admin.php for module example
 */
Route::get('admin-dashboard', 'SuperAdmin\Dashboard@index')->name('admin.dashboard');
Route::group(['name' => 'subscriptions'], function () {
    Route::resource('plans', 'SuperAdmin\Plans');
    Route::get('plans/{id}/destroy', 'SuperAdmin\Plans@destroy')->name('plans.delete');
    Route::get('plans/edit/{id}', 'SuperAdmin\Plans@edit')->name('plans.edit');

    Route::resource('subscriptions', 'SuperAdmin\Subscriptions');

    Route::get('plan/{id?}', 'SuperAdmin\Subscriptions@getPlansDetails')->name('subscriptions.plans.edit');
    Route::get('transactions-report',[App\Http\Controllers\SuperAdmin\Transactions::class,'index'])->name('transactions-report');

});
Route::group(['prefix' => 'auth'], function () {
    Route::get('logout', 'Auth\SuperAdmin\Login@destroy')->name('logout.admin');

});


Route::group(['prefix' => 'operator'], function () {

    Route::get('', 'App\Http\Controllers\SuperAdmin\Operator@index')->name('super_admin.operator.index');
    // Route::get('{operator}', 'App\Http\Controllers\SuperAdmin\Operator@show')->name('super_admin.operator.show');
    
    Route::get('create', 'App\Http\Controllers\SuperAdmin\Operator@create')->name('super_admin.operator.create');
    Route::post('store', 'App\Http\Controllers\SuperAdmin\Operator@store')->name('super_admin.operator.store');

    Route::get('edit/{id}', 'App\Http\Controllers\SuperAdmin\Operator@edit')->name('super_admin.operator.edit');
    Route::patch('update/{id}', 'App\Http\Controllers\SuperAdmin\Operator@update')->name('super_admin.operator.update');

});