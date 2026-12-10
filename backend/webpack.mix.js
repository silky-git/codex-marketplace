const mix = require("laravel-mix");
require("laravel-mix-tailwind");

/*
 |--------------------------------------------------------------------------
 | Mix Asset Management
 |--------------------------------------------------------------------------
 |
 | Mix provides a clean, fluent API for defining some Webpack build steps
 | for your Laravel application. By default, we are compiling the Sass
 | file for the application as well as bundling up all the JS files.
 |
 */

//mix.js('resources/assets/js/views/**/*.js', 'public/js')

mix.setPublicPath("public/")
    .webpackConfig({
        output: {
            publicPath: "public/js/",
            filename: "[name].js",
            chunkFilename: "[name].js",
        },
        stats: {
            children: true,
        },
    })
    .options({
        terser: {
            extractComments: false,
        },
    })


// Auth
.js("resources/assets/js/views/auth/common.js", "public/js/auth/common.min.js")
    .js("resources/assets/js/views/auth/users.js", "public/js/auth/users.min.js")
    .js("resources/assets/js/views/auth/permissions.js", "public/js/auth/permissions.min.js")
    .js("resources/assets/js/views/auth/roles.js", "public/js/auth/roles.min.js")

// Banking
.js("resources/assets/js/views/banking/accounts.js", "public/js/banking/accounts.min.js")
    .js("resources/assets/js/views/banking/transactions.js", "public/js/banking/transactions.min.js")
    .js("resources/assets/js/views/banking/transfers.js", "public/js/banking/transfers.min.js")
    .js("resources/assets/js/views/banking/reconciliations.js", "public/js/banking/reconciliations.min.js")

// Common
.js("resources/assets/js/views/common/contacts.js", "public/js/common/contacts.min.js")
    .js("resources/assets/js/views/common/companies.js", "public/js/common/companies.min.js")
    .js("resources/assets/js/views/common/dashboards.js", "public/js/common/dashboards.min.js")
    .js("resources/assets/js/views/common/documents.js", "public/js/common/documents.min.js")
    .js("resources/assets/js/views/common/imports.js", "public/js/common/imports.min.js")
    .js("resources/assets/js/views/common/items.js", "public/js/common/items.min.js")
    .js("resources/assets/js/views/common/reports.js", "public/js/common/reports.min.js")

// Install
.js("resources/assets/js/install.js", "public/js/install.min.js")
    .js("resources/assets/js/views/install/update.js", "public/js/install/update.min.js")

//Wizard
.js("resources/assets/js/wizard.js", "public/js/wizard/wizard.min.js")

// Modules
.js("resources/assets/js/views/modules/apps.js", "public/js/modules/apps.min.js")
    .js("modules/Warehouse/Resources/assets/js/zone.js", "public/js/warehouse/zone.min.js")
    .js("modules/Warehouse/Resources/assets/js/shelve.js", "public/js/warehouse/shelve.min.js")
    .js("modules/Warehouse/Resources/assets/js/binLocation.js", "public/js/warehouse/binLocation.min.js")
    .js('modules/Warehouse/Resources/assets/js/fulfillments.js', 'public/js/warehouse/fulfillments.min.js')
    .js('modules/Warehouse/Resources/assets/js/fulfillment-show.js', 'public/js/warehouse/fulfillment-show.min.js')
    .js('modules/Warehouse/Resources/assets/js/fulfillment-direct-option.js', 'public/js/warehouse/fulfillment-direct-option.min.js')
    .js('modules/Warehouse/Resources/assets/js/fulfillment-pending.js', 'public/js/warehouse/fulfillment-pending.min.js')
    .js('modules/Warehouse/Resources/assets/js/fulfillment-packing.js', 'public/js/warehouse/fulfillment-packing.min.js')
    .js('modules/Warehouse/Resources/assets/js/fulfillment-shipping.js', 'public/js/warehouse/fulfillment-shipping.min.js')
    .js("modules/DoubleEntry/Resources/assets/js/accounts-chart.js", "public/js/double-entry/accounts-chart.min.js")
    .js("modules/Warehouse/Resources/assets/js/rack.js", "public/js/warehouse/rack.min.js")

// Portal
.js("resources/assets/js/views/portal/apps.js", "public/js/portal/apps.min.js")
    // Modules

// Settings
.js('resources/assets/js/views/settings/categories.js', 'public/js/settings/categories.min.js')
    .js('resources/assets/js/views/settings/currencies.js', 'public/js/settings/currencies.min.js')
    .js('resources/assets/js/views/settings/settings.js', 'public/js/settings/settings.min.js')
    .js('resources/assets/js/views/settings/taxes.js', 'public/js/settings/taxes.min.js')
    .js('resources/assets/js/views/superadmin/plans.js', 'public/js/superadmin/plans.min.js')
    .js('resources/assets/js/views/superadmin/operators.js', 'public/js/superadmin/operators.min.js')
    .js('resources/assets/js/views/superadmin/subscriptions.js', 'public/js/superadmin/subscriptions.min.js')


//credit notes
.js("resources/assets/js/views/credit-notes/documents.js", "public/js/credit-notes/documents.min.js")
//debit noted
.js('modules/CreditDebitNotes/Resources/assets/js/debit_notes/documents.js', 'public/js/debit-notes/documents.min.js')
// Modules
.js("resources/assets/js/modules/pos/main.js", "public/js/modules/Pos/main.min.js") // POS
    .js("resources/assets/js/views/pos/cash-register.js", "public/js/pos/cash-register.min.js") // POS
    .js("resources/assets/js/modules/warehouse/items-bin-location.js", "public/js/modules/Warehouse/items-bin-location.min.js") // Inventory


    //inventory
    .js('modules/Inventory/Resources/assets/js/items.js', 'public/js/inventory/items.min.js')
    .js('modules/Inventory/Resources/assets/js/batches.js', 'public/js/inventory/batches.min.js')
    .js('modules/Inventory/Resources/assets/js/item_groups.js', 'public/js/inventory/item_groups.min.js')
    .js('modules/Inventory/Resources/assets/js/modifiers.js', 'public/js/inventory/modifiers.min.js')
    .js('modules/Inventory/Resources/assets/js/bundles.js', 'public/js/inventory/bundles.min.js')
    .js('modules/Inventory/Resources/assets/js/manufacturer.js', 'public/js/inventory/manufacturer.min.js')
    .js('modules/Inventory/Resources/assets/js/warehouse.js', 'public/js/inventory/warehouses.min.js')
    .js('modules/Inventory/Resources/assets/js/quality_measures.js', 'public/js/inventory/quality_measures.min.js')
    .js('modules/Marketplace/Resources/assets/js/chats.js', 'public/js/marketplace/chats.min.js')
    .js('modules/Inventory/Resources/assets/js/variants.js', 'public/js/inventory/variants.min.js')
    .js('modules/Inventory/Resources/assets/js/transfer_order.js', 'public/js/Inventory/transfer_orders.min.js')
    .js('modules/Inventory/Resources/assets/js/adjustment.js', 'public/js/inventory/adjustments.min.js' )
    .js('modules/Inventory/Resources/assets/js/histories.js', 'public/js/Inventory/histories.min.js' )


    //marketplace
    .js('modules/Marketplace/Resources/assets/js/views/home.js', 'public/js/marketplace/home.min.js')
    .js('modules/Marketplace/Resources/assets/js/views/search.js', 'public/js/marketplace/search.min.js')
    .js('modules/Marketplace/Resources/assets/js/views/product.js', 'public/js/marketplace/product.min.js')
    .js('modules/Marketplace/Resources/assets/js/views/vendor.js', 'public/js/marketplace/vendor.min.js')
    .js('modules/Marketplace/Resources/assets/js/views/vendors.js', 'public/js/marketplace/vendors.min.js')
    .js('modules/Marketplace/Resources/assets/js/views/categories.js', 'public/js/marketplace/categories.min.js')

    .js('modules/Marketplace/Resources/assets/js/views/category.js', 'public/js/marketplace/category.min.js')
    .js('modules/Marketplace/Resources/assets/js/views/addressbook.js', 'public/js/marketplace/addressbook.min.js')
    .js('modules/Marketplace/Resources/assets/js/views/cart.js', 'public/js/marketplace/cart.min.js')
    .js('modules/Marketplace/Resources/assets/js/views/checkout.js', 'public/js/marketplace/checkout.min.js')
    .js('modules/Marketplace/Resources/assets/js/views/orders.js', 'public/js/marketplace/orders.min.js')
    .js('modules/Marketplace/Resources/assets/js/views/order.js', 'public/js/marketplace/order.min.js')
    .js('modules/Marketplace/Resources/assets/js/views/items.js', 'public/js/marketplace/items.min.js')


//Assets Modules
.js("modules/Assets/Resources/assets/js/assets.js", "public/js/assets/assets.min.js")


//Cost center Module
.js("modules/CostCenters/Resources/assets/js/cost-centers.js", "public/js/cost-center/cost-center.min.js")

// KPI
.js("resources/assets/js/main.js", "public/js/kpi/main.min.js")

// POS
.js('modules/Pos/Resources/assets/js/promotions.js', 'public/js/pos/promotions.min.js')

// report
.js("resources/assets/js/modules/reports/main.js", "public/js/reports/main.min.js")

// POSexhibition_integration
.js("modules/Pos/Resources/assets/js/pos/exhibition_integration.js", "public/js/pos/exhibition_integration.min.js")
.js("modules/Pos/Resources/assets/js/pos/nami.js", "public/js/pos/nami.min.js")

.js("modules/CompositeItems/Resources/assets/js/composite-items.js", "public/js/composite-items/composite-items.min.js")

//HR

.js("modules/Employees/Resources/assets/js/employee.js", "public/js/employees/employees.min.js")
.js("modules/Payroll/Resources/assets/js/pay-calendar.js", "public/js/pay-calendars/pay-calendars.min.js")
.js("modules/Payroll/Resources/assets/js/run-payroll.js", "public/js/run-payrolls/run-payrolls.min.js")


//Accounting

.js("modules/DoubleEntry/Resources/assets/js/journal-entries.js", "public/js/journal-entries/journal-entries.min.js")

.vue()

.postCss("resources/assets/sass/app.css", "public/css", [
        require("tailwindcss"),
    ])
    .tailwind("./tailwind.config.js");

if (mix.inProduction()) {
    mix.version();
}
