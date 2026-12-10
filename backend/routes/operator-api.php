<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Kpi\API\Login as KpiApiLogin;
use App\Http\Controllers\Kpi\Operator\OperatorUserController;
use App\Http\Controllers\Kpi\Operator\OperatorRoleController;
use App\Http\Controllers\Kpi\Operator\PermissionController;
use App\Http\Controllers\Kpi\VendorsController;
use App\Http\Controllers\Kpi\Payments\Checkout\PaymentCheckoutController as ApiPaymentMethodController;
use App\Http\Controllers\Kpi\Payments\CheckoutPaymentController;
use App\Http\Controllers\Kpi\Payments\HyperpayWebhookController;
use App\Http\Controllers\Kpi\Payments\PaymentMethodController as AdminPaymentMethodController;
use App\Http\Controllers\Kpi\EmailSettingsController;



Route::post('kpi/login', [KpiApiLogin::class, 'store'])
    ->withoutMiddleware(['auth:api', 'company.identify', 'language', 'api-language']);

    Route::middleware('auth:operator')->group(function () {

        Route::middleware('operator.permission:smtp.configure')->group(function () {
            Route::get('kpi/settings/email', [EmailSettingsController::class, 'show']);
            Route::post('kpi/settings/email', [EmailSettingsController::class, 'update']);
    });

    Route::post('kpi/logout', [KpiApiLogin::class, 'destroy'])->name('kpi.logout');

        /*
        // Permissions & Roles
        Route::prefix('kpi')->group(function () {

            Route::middleware('operator.permission:roles.manage')->group(function () {
                Route::apiResource('roles', OperatorRoleController::class);
                Route::get('permissions', PermissionController::class);
            });

            // User Management
            Route::middleware('operator.permission:users.manage')->group(function () {
                Route::post('operators', [OperatorUserController::class, 'store']);
                Route::put('operators/{operator}', [OperatorUserController::class, 'update']);
                Route::patch('operators/{operator}/role', [OperatorUserController::class, 'assignRole']);
                Route::patch('operators/{operator}/status', [OperatorUserController::class, 'toggleStatus']);
            });

        });  */


    Route::group(['prefix' => 'kpi', 'namespace' => '\App\Http\Controllers\Kpi'], function () {

        // Data & Dashboard Results
        Route::get("results", "Data@index")->name("api.kpi.results.index");
        Route::get("common", "Main@index")->name("api.kpi.common.index");
        Route::get("inventory/results", "Inventory@index")->name("api.kpi.inventory.index");
        Route::get("registers/results", "Register@index")->name("api.kpi.register.index");
        Route::get("vendor/{tenant_id}/{location_id}", "Data@vendor")->name("api.kpi.vendor.details");
        Route::get("receipt/{order}", "Data@getReceipt")->name("api.kpi.receipt.show");

        // User Management
        Route::get("userslist", "User@index")->name("api.kpi.users.index");
        Route::post("saveuser", "User@store")->name("api.kpi.users.store");
        Route::get("getuser/{user}", "User@show")->name("api.kpi.users.show");
        Route::put("updateuser/{user}", "User@update")->name("api.kpi.users.update");
        Route::delete("deleteuser/{user}", "User@destroy")->name("api.kpi.users.destroy");

        // Items & Tenants
        Route::get("tenants", "Data@getTenantsOnly")->name("api.kpi.tenants.index");
        Route::post('tenants/register', 'Data@registerTenant')->name('api.kpi.tenants.register');
        Route::get("tenantitems", "ItemsController@tenant_details")->name("api.kpi.items.tenant");
        Route::delete("items/{id}", "ItemsController@destroy")->name("api.kpi.items.destroy");
        Route::get("items/{tenant_id}", "ItemsController@items")->name("api.kpi.items.details");
        Route::get("tenant/items/{tenant_id}", "ItemsController@items");
        Route::post('tenants/update-status', 'Data@updateTenantStatus');
        Route::post("items/import-bulk", "ItemsController@bulkImport")->name("api.kpi.items.import-bulk");
        Route::post("items/update-status", "ItemsController@updateStatus")->name("api.kpi.items.update-status");
        Route::post("items/update-featured", "ItemsController@updateFeatured")->name("api.kpi.items.update-featured");
        // Subscriptions
        Route::get("subscriptionslist", "Subscriptions@index")->name("api.kpi.subscriptions.index");

        // Profile & Settings
        Route::get('user/info', 'Dashboard\Profile@getProfile')->name('api.kpi.profile.index');
        Route::post('user/info', 'Dashboard\Profile@update')->name('api.kpi.profile.update');
        Route::post('password', 'Dashboard\Profile@updatePassword')->name('api.kpi.password.update');

        Route::get("results", "Data@index")->name("kpi.dashboard.index");

        // marketpalce category for Kpi
        Route::get("marketplace-categories", "MarketPlaceCategoryController@index")->name("api.kpi.marketplace-categories.index");
        Route::post("marketplace-categories", "MarketPlaceCategoryController@store")->name("api.kpi.marketplace-categories.store");
        Route::get("marketplace-categories/{category}", "MarketPlaceCategoryController@show")->name("api.kpi.marketplace-categories.show");
        Route::put("marketplace-categories/{category}", "MarketPlaceCategoryController@update")->name("api.kpi.marketplace-categories.update");
        Route::delete("marketplace-categories/{category}", "MarketPlaceCategoryController@destroy")->name("api.kpi.marketplace-categories.destroy");
        Route::get('marketplace/parent-categories', 'Data@getParentCategories');
        Route::get("marketplace-categories/{category}", "MarketPlaceCategoryController@show")->name("api.kpi.marketplace-categories.show");

        //vendor bulk upload
        Route::post('vendors/bulk-upload', [VendorsController::class, 'bulkUpload']);
        // merchant
        Route::get("merchants", "Data@getMerchantsList")->name("api.kpi.merchants.index");
        Route::post("merchants/approve-to-seller", "Data@approveToSeller");


        // Permissions & Roles
        Route::middleware('operator.permission:roles.manage')->group(function () {
            Route::apiResource('roles', OperatorRoleController::class);
            Route::get('permissions', PermissionController::class);
            });

            //User Management
        Route::middleware('operator.permission:users.manage')->group(function () {
            Route::post('operators', [OperatorUserController::class, 'store']);
            Route::put('operators/{operator}', [OperatorUserController::class, 'update']);
            Route::patch('operators/{operator}/role', [OperatorUserController::class, 'assignRole']);
            Route::patch('operators/{operator}/status', [OperatorUserController::class, 'toggleStatus']);
        });


        Route::middleware('operator.permission:settings.manage')->group(function () {
            // Payment methods tabs
            Route::get('payments/methods', [AdminPaymentMethodController::class, 'index']);

            Route::get('payments/methods/{code}',[AdminPaymentMethodController::class, 'show']);

            Route::put('payments/methods/{code}',[AdminPaymentMethodController::class, 'update']);
        });

        // Enabled payment methods for checkout
        Route::get('payment-methods',[ApiPaymentMethodController::class, 'enabledMethods']);

    });

});


// Route::group(['as' => 'api.', 'middleware' => 'api-language'], function () {
//     // Ping
//     Route::get('ping', 'Common\Ping@pong')->name('ping');

//     // Users
//     Route::get('users/{user}/enable', 'Auth\Users@enable')->name('users.enable');
//     Route::get('users/{user}/disable', 'Auth\Users@disable')->name('users.disable');
//     Route::apiResource('users', 'Auth\Users');

//     // Companies
//     Route::get('companies/{company}/owner', 'Common\Companies@canAccess')->name('companies.owner');
//     Route::get('companies/{company}/enable', 'Common\Companies@enable')->name('companies.enable');
//     Route::get('companies/{company}/disable', 'Common\Companies@disable')->name('companies.disable');
//     Route::apiResource('companies', 'Common\Companies', ['middleware' => ['dropzone']]);

//     // Dashboards
//     Route::get('dashboards/{dashboard}/enable', 'Common\Dashboards@enable')->name('dashboards.enable');
//     Route::get('dashboards/{dashboard}/disable', 'Common\Dashboards@disable')->name('dashboards.disable');
//     Route::apiResource('dashboards', 'Common\Dashboards');

//     // Items
//     Route::get('items/{item}/enable', 'Common\Items@enable')->name('items.enable');
//     Route::get('items/{item}/disable', 'Common\Items@disable')->name('items.disable');
//     Route::apiResource('items', 'Common\Items', ['middleware' => ['dropzone']]);

//     // Contacts
//     Route::get('contacts/{contact}/enable', 'Common\Contacts@enable')->name('contacts.enable');
//     Route::get('contacts/{contact}/disable', 'Common\Contacts@disable')->name('contacts.disable');
//     Route::apiResource('contacts', 'Common\Contacts');

//     // Documents
//     Route::get('documents/{document}/received', 'Document\Documents@received')->name('documents.received');
//     Route::apiResource('documents', 'Document\Documents', ['middleware' => ['date.format', 'money', 'dropzone']]);
//     Route::apiResource('documents.transactions', 'Document\DocumentTransactions', ['middleware' => ['date.format', 'money', 'dropzone']]);

//     // Accounts
//     Route::get('accounts/{account}/enable', 'Banking\Accounts@enable')->name('accounts.enable');
//     Route::get('accounts/{account}/disable', 'Banking\Accounts@disable')->name('accounts.disable');
//     Route::apiResource('accounts', 'Banking\Accounts', ['middleware' => ['date.format', 'money', 'dropzone']]);

//     // Reconciliations
//     Route::apiResource('reconciliations', 'Banking\Reconciliations', ['middleware' => ['date.format', 'money', 'dropzone']]);

//     // Transactions
//     Route::apiResource('transactions', 'Banking\Transactions', ['middleware' => ['date.format', 'money', 'dropzone']]);

//     // Transfers
//     Route::apiResource('transfers', 'Banking\Transfers', ['middleware' => ['date.format', 'money', 'dropzone']]);

//     // Reports
//     Route::resource('reports', 'Common\Reports');

//     // Categories
//     Route::get('categories/{category}/enable', 'Settings\Categories@enable')->name('categories.enable');
//     Route::get('categories/{category}/disable', 'Settings\Categories@disable')->name('categories.disable');
//     Route::apiResource('categories', 'Settings\Categories');

//     // Currencies
//     Route::get('currencies/{currency}/enable', 'Settings\Currencies@enable')->name('currencies.enable');
//     Route::get('currencies/{currency}/disable', 'Settings\Currencies@disable')->name('currencies.disable');
//     Route::apiResource('currencies', 'Settings\Currencies');

//     // Taxes
//     Route::get('taxes/{tax}/enable', 'Settings\Taxes@enable')->name('taxes.enable');
//     Route::get('taxes/{tax}/disable', 'Settings\Taxes@disable')->name('taxes.disable');
//     Route::apiResource('taxes', 'Settings\Taxes');

//     // Settings
//     Route::apiResource('settings', 'Settings\Settings');

//     // Translations
//     Route::get('translations/{locale}/all', 'Common\Translations@all')->name('translations.all');
//     Route::get('translations/{locale}/{file}', 'Common\Translations@file')->name('translations.file');
// });
