<?php

use Illuminate\Support\Facades\Route;


// Dashboard pages
Route::get('/dashboard', 'Dashboard\Home@index')->name('kpi.dashboard.index')->where(['all' => '.*']);
Route::get('/profile', 'Dashboard\Home@index')->name('kpi.dashboard.profile')->where(['all' => '.*']);
Route::get('/tenants', 'Dashboard\Home@index')->name('kpi.dashboard.tenants')->where(['all' => '.*']);
Route::get('/registers', 'Dashboard\Home@index')->name('kpi.dashboard.registers')->where(['all' => '.*']);
Route::get('/inventory', 'Dashboard\Home@index')->name('kpi.dashboard.inventory')->where(['all' => '.*']);
Route::get('/settings', 'Dashboard\Home@index')->name('kpi.dashboard.settings')->where(['all' => '.*']);
Route::get("tenants/details/{tenant_id}/{order_id}","Dashboard\Home@index")->where(['all' => '.*']);
Route::get('/items', 'Dashboard\Home@index')->name('kpi.dashboard.inventory')->where(['all' => '.*']);
Route::get('/items/{id}', 'Dashboard\Home@index')->name('kpi.dashboard.inventory')->where(['all' => '.*']);
Route::get('/users', 'Dashboard\Home@index')->name('kpi.dashboard.inventory')->where(['all' => '.*']);


Route::post('settings', 'Dashboard\Settings@update')->name('kpi.settings.update');

Route::get("common","Main")->name("kpi.common.index");
Route::get("results","Data@index")->name("kpi.results.index");
Route::get("inventory/results","Inventory@index")->name("kpi.results.index");


Route::get("vendor/{tenant_id}/{location_id}","Data@vendor")->name("kpi.vendor.details");
Route::get("registers/results","Register@index")->name("kpi.register.index");

Route::get('user/info', 'Dashboard\Profile@getProfile')->name('kpi.profile.index');
Route::post('user/info', 'Dashboard\Profile@update')->name('kpi.profile.update');
Route::post('logout', 'Dashboard\Profile@destroy')->name('kpi.logout');
Route::post('password', 'Dashboard\Profile@updatePassword')->name('kpi.password.update');

Route::get("receipt/{order}","Data@getReceipt")->name("kpi.receipt.show");






// items data by tenant
Route::get("tenant_items","ItemsController@tenant_details")->name("kpi.items.tenant");
Route::get("items/{tenant_id}","ItemsController@items")->name("kpi.items.details");
Route::get("tenant/items/{tenant_id}","ItemsController@items")->name("kpi.items.details");

// users
Route::get("users_list","User@index")->name("kpi.users.index");
Route::post("save_user","User@store")->name("kpi.users.store");
Route::delete("delete_user/{user}","User@destroy")->name("kpi.users.destroy");
Route::get("get_user/{user}","User@show")->name("kpi.users.show");
Route::put("update_user/{user}","User@update")->name("kpi.users.update");


//subscriptions
Route::get("subscriptions","Dashboard\Home@index")->name("kpi.subscriptions.index")->where(['all' => '.*']);
Route::get("subscriptions_list","Subscriptions@index")->name("kpi.subscriptions.index");


