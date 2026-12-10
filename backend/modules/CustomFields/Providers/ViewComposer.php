<?php

namespace Modules\CustomFields\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ViewComposer extends ServiceProvider
{
    /**
     * Register bindings in the container.
     *
     * @return void
     */
    public function boot()
    {
        View::composer([
            'common.companies.create',
            'common.companies.edit',
            'common.items.create',
            'common.items.edit',
            'sales.invoices.create',
            'sales.invoices.edit',
            'sales.customers.create',
            'sales.customers.edit',
            'purchases.bills.create',
            'purchases.bills.edit',
            'purchases.vendors.create',
            'purchases.vendors.edit',
            'banking.accounts.create',
            'banking.accounts.edit',
            'banking.transactions.create',
            'banking.transactions.edit',
            'banking.transfers.create',
            'banking.transfers.edit',
            'modals.customers.create',
            'modals.customers.edit',
            'modals.vendors.create',
            'modals.vendors.edit',
            'modals.items.create',
            'modals.accounts.create',
            'modals.documents.payment',
            'employees::employees.create',
            'employees::employees.edit',
            'employees::settings.departments.create',
            'employees::settings.departments.edit',
            'assets::assets.create',
            'assets::assets.edit',
            'expenses::expense_claims.create',
            'expenses::expense_claims.edit',
        ], 'Modules\CustomFields\Http\ViewComposers\Field');

        View::composer([
            'banking.accounts.show',
            'sales.customers.show',
            'purchases.vendors.show',
            'inventory::items.show',
            'assets::assets.show',
            'employees::employees.show',
            'components.documents.template.line-item',
            'components.documents.show.content',
            'components.transactions.show.content',
        ], 'Modules\CustomFields\Http\ViewComposers\FieldShow');
    }

    /**
     * Register the service provider.
     *
     * @return void
     */
    public function register()
    {
        //
    }
}
