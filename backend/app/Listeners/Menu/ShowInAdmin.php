<?php

namespace App\Listeners\Menu;

use App\Models\Common\Report;
use App\Models\Module\Module;
use App\Traits\Permissions;
use App\Events\Menu\AdminCreated as Event;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

class ShowInAdmin
{
    use Permissions;

    /**
     * Handle the event.
     *
     * @param  $event
     * @return void
     */
    public function handle(Event $event)
    {
        $menu = $event->menu;

        $attr = ['icon' => ''];


        //Document file manager
        // $title = trim(trans('general.documents_file_manager'));
        // if ($this->canAccessMenuItem($title, 'read-file-manager')) {
        //     // $menu->route('uploads.index', $title, [], 2, ['icon' => 'folder']);
        //     //link this https://silkysys-doc.vercel.app/f.html to the menu
        //     $menu->url(env("DOCUMENT_FILE_MANAGER_URL",'https://silkysys-doc.vercel.app'), $title, 59, ['icon' => 'folder', 'target' => '_blank']);

        // }

        // Dashboards
        $title = trim(trans_choice('general.dashboards', 1));
        if ($this->canAccessMenuItem($title, 'read-common-dashboards')) {
            $inactive = ('dashboard' != Route::currentRouteName()) ? true : false;
            $menu->route('dashboard', $title, [], 10, ['icon' => 'speed', 'inactive' => $inactive]);
        }

        // Items
        $title = trim(trans_choice('general.items', 2));
        if ($this->canAccessMenuItem($title, 'read-common-items')) {
            $menu->route('items.index', $title, [], 20, ['icon' => 'inventory_2']);
        }

        // Sales
        $title = trim(trans_choice('general.sales', 2));
        if ($this->canAccessMenuItem($title, ['read-sales-invoices', 'read-sales-customers'])) {
            $menu->dropdown($title, function ($sub) use ($attr) {
                $title = trim(trans_choice('general.invoice', 2));
                if ($this->canAccessMenuItem($title, 'read-sales-invoices')) {
                    $sub->route('invoices.index', $title, [], 10, $attr);
                }

                $title = trim(trans_choice('general.customers', 2));
                if ($this->canAccessMenuItem($title, 'read-sales-customers')) {
                    $sub->route('customers.index', $title, [], 20, $attr);
                }
            }, 30, [
                'title' => $title,
                'icon' => 'payments',
            ]);
        }

        // Purchases
        $title = trim(trans_choice('general.purchases', 2));
        if ($this->canAccessMenuItem($title, ['read-purchases-bills', 'read-purchases-vendors'])) {
            $menu->dropdown($title, function ($sub) use ($attr) {
                $title = trim(trans_choice('general.bills', 2));
                if ($this->canAccessMenuItem($title, 'read-purchases-bills')) {
                    $sub->route('bills.index', $title, [], 10, $attr);
                }

                $title = trim(trans_choice('general.vendors', 2));
                if ($this->canAccessMenuItem($title, 'read-purchases-vendors')) {
                    $sub->route('vendors.index', $title, [], 20, $attr);
                }
            }, 40, [
                'title' => $title,
                'icon' => 'shopping_cart',
            ]);
        }

        // financial
        $title = trim(trans('double-entry::general.accounting'));
        if ($this->canAccessMenuItem($title, ['read-budgets-budgets'])) {
            $menu->dropdown($title, function ($sub) use ($attr, $menu) {
                $user = user();

                //chart-of-accounts
                $double_entry_module = Module::alias('double-entry')->enabled()->first();
                if ($double_entry_module) {

                    if ($user->can([
                        'read-double-entry-chart-of-accounts',
                    ])) {
                        $sub->route('double-entry.chart-of-accounts.index', trans_choice('double-entry::general.chart_of_accounts', 2), [], 9, []);
                    }
                }

                //cost-centers
                $cost_centers_module = Module::alias('cost-centers')->enabled()->first();
                if ($cost_centers_module) {

                    if ($user->can([
                        'read-cost-centers-main',
                    ])) {
                        $sub->route('cost-centers.cost-centers.index', trans_choice('cost-centers::general.title', 2), [], 10, []);
                    }
                }

                //assets
                $assets_module = Module::alias('assets')->enabled()->first();
                if ($assets_module) {

                    if ($user->can([
                        'read-assets-assets',
                    ])) {
                        $title = trim(trans('assets::general.name'));
                        $sub->route('assets.assets.index', $title, [], 10, $attr);
                    }
                }


                $title = trim(trans_choice('general.transactions', 2));
                if ($this->canAccessMenuItem($title, 'read-banking-transactions')) {
                    $sub->route('transactions.index', $title, [], 20, $attr);
                }




                $general_ledger = Report::where('class', 'Modules\DoubleEntry\Reports\GeneralLedger')->first();
                if ($general_ledger) {
                    $title = trim(trans('double-entry::general.general_ledger'));
                    $sub->url('/' . company_id() . '/common/reports/' . $general_ledger->id, $title, 59, ['icon' => '', 'target' => '_blank']);
                }

                if ($double_entry_module) {

                    if ($user->can([
                        'read-double-entry-journal-entry',
                    ])) {
                        $sub->route('double-entry.journal-entry.index', trans('double-entry::general.journal_entry'), [], 20, []);
                    }
                }

                $budgets_module = Module::alias('budgets')->enabled()->first();
                if ($budgets_module) {

                    if ($user->can([
                        'read-budgets-budgets',
                    ])) {
                        $title = trim(trans('budgets::general.name'));
                        $sub->route('budgets.index', $title, [], 60, $attr);
                    }
                }
            }, 50, [
                'title' => $title,
                'icon' => 'paid',
            ]);
        } //end financial


        // Banking
        $title = trim(trans('general.banking'));
        if ($this->canAccessMenuItem($title, ['read-banking-accounts', 'read-banking-transfers', 'read-banking-transactions', 'read-banking-reconciliations'])) {
            $menu->dropdown($title, function ($sub) use ($attr) {
                $title = trim(trans_choice('general.accounts', 2));
                if ($this->canAccessMenuItem($title, 'read-banking-accounts')) {
                    $sub->route('accounts.index', $title, [], 10, $attr);
                }


                $title = trim(trans_choice('general.transfers', 2));
                if ($this->canAccessMenuItem($title, 'read-banking-transfers')) {
                    $sub->route('transfers.index', $title, [], 30, $attr);
                }

                $title = trim(trans_choice('general.reconciliations', 2));
                if ($this->canAccessMenuItem($title, 'read-banking-reconciliations')) {
                    $sub->route('reconciliations.index', $title, [], 40, $attr);
                }
            }, 50, [
                'title' => $title,
                'icon' => 'account_balance',
            ]);
        }

        // Reports
        $title = trim(trans_choice('general.reports', 2));
        if ($this->canAccessMenuItem($title, 'read-common-reports')) {
            $menu->route('reports.index', $title, [], 60, ['icon' => 'donut_small']);
        }


        // Reports
        $title = trim("Custom Reports");
        if ($this->canAccessMenuItem($title, 'read-common-reports')) {
            $menu->route('erp.reports.index', $title, [], 60, ['icon' => 'donut_small']);
        }

        //Ai Assistant

        $user = user();
        if ($user->can([
            'read-ai-panel',
        ])) {
            $title = __('general.ai_assistant');
            $menu->route('ai.index', $title, [], 70, ['icon' => 'smart_toy']);
        }



        // Apps
        $title = trim(trans_choice('general.modules', 2)); //removed app menu
        // if ($this->canAccessMenuItem($title, 'read-modules-home')) {
        //     $active = (Str::contains(Route::currentRouteName(), 'apps')) ? true : false;
        //     $menu->route('apps.home.index', $title, [], 80, ['icon' => 'rocket_launch', 'active' => $active]);
        // }
    }
}
