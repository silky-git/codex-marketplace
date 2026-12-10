<?php

use App\Http\Controllers\Plugins\ItbaController;
use App\Utilities\ResponseBuilder;
use Illuminate\Support\Facades\Route;
use Modules\Pos\Http\Controllers\Api\StcPayment;

Route::group(["prefix" => "api", "as" => "api.", 'middleware' => 'api-language'], function () {

    Route::group(["prefix" => "sales"], function () {

        Route::get('customers/creation-data', 'Sales\CustomersController@creationData');
        Route::resource('customers', 'Sales\CustomersController');
        Route::post('customers/import', 'Sales\CustomersController@import');
    });

    // Auth
    Route::group(["prefix" => "auth"], function () {
        Route::resource('profile', 'Profile\ProfileController')->parameters([
            'profile' => 'user'
        ])->missing(function () {
            $msg = __("Not Found");
            return ResponseBuilder::asError(404)->withMessage($msg['message'] ?? $msg)->withHttpCode(404)->build();;
        });

        Route::post('logout', 'Auth\Logout')->name('logout');

        Route::resource('permissions', 'Auth\Permissions')->only('index');

        Route::resource('roles', 'Auth\Roles')->missing(function () {
            $msg = __("Not Found");
            return ResponseBuilder::asError(404)->withMessage($msg['message'] ?? $msg)->withHttpCode(404)->build();;
        });
        Route::get('roles/permissions/{id}', 'Auth\Roles@getRolePermissions')->name("roles.permissions.show");
    });

    Route::group(["prefix" => "inventory"], function () {
        Route::resource("categories", "Category\CategoryController");
    });

    Route::group(["prefix" => "settings"], function () {
        Route::resource('currencies', 'Currencies\Currencies')->only(['index', 'show']);

        Route::get('company', 'Company\CompanyController@index')->name('company.index');

        Route::patch('company', 'Company\CompanyController@update')->name('company.update');

        Route::resource('taxes', 'Tax\TaxController');
    });

    Route::group(["prefix" => "nearpay"], function () {
        Route::get('configure/{terminal_id?}', 'PaymentGateway\NearPay@configure')->name("nearpay.configure");
    });

    Route::group(["prefix" => "common"], function () {

        Route::resource('reports', 'Reports\ReportsController');
    });

    Route::get('company/subscription', 'Common\Companies@companySubscription')->name('company.subscription');

    Route::group(["prefix" => "stcpay"], function () {
        Route::post('autherize', [StcPayment::class, 'autherize']);
        Route::post('confirm', [StcPayment::class, 'confirm']);
    });

    Route::group(["prefix" => "plugins"], function () {
        Route::group(["prefix" => "itba-service"], function () {
            Route::get('search-reservation', [ItbaController::class, 'searchReservation']);
        });
    });
});
