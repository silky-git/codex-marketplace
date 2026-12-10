<?php

namespace Modules\Expenses\Listeners\Update;

use App\Abstracts\Listeners\Update as Listener;
use App\Events\Install\UpdateFinished;
use App\Jobs\Common\CreateWidget;
use App\Models\Common\Company;
use App\Models\Module\Module;
use App\Traits\Jobs;
use App\Traits\Permissions;
use App\Traits\Sources;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

class Version200 extends Listener
{
    use Jobs, Permissions, Sources;

    const ALIAS = 'expenses';

    const VERSION = '2.0.0';

    /**
     * Handle the event.
     *
     * @param  $event
     * @return void
     */
    public function handle(UpdateFinished $event)
    {
        if ($this->skipThisUpdate($event)) {
            return;
        }

        $this->deleteOldWidgets();

        $this->updateCompanies();

        $this->updatePermissions();

        $this->deleteOldFiles();
    }

    public function updatePermissions()
    {
        // Detach depreciated permissions from the related roles
        $roles = [
            'admin' => [
                'read-expenses-widgets-expense-claim-statuses',
                'read-expenses-widgets-expense-claim-sums',
            ],
            'manager' => [
                'read-expenses-widgets-expense-claim-statuses',
                'read-expenses-widgets-expense-claim-sums',
            ],
            'employee' => [
                'read-expenses-widgets-expense-claims-approved',
                'read-expenses-widgets-expense-claims-opened',
                'read-expenses-widgets-expense-claims-paid',
                'read-expenses-widgets-payments-amount-received-for-claims',
                'read-expenses-widgets-payments-amount-to-be-paid-for-claims',
                'read-expenses-widgets-payments-received-for-claims',
                'read-expenses-widgets-total-claims-amount',
            ],
        ];

        $this->detachPermissionsByRoleNames($roles);

        // Attach new permissions to the related role
        $roles = [
            'admin' => [
                'expenses-widgets-pending-expenses' => 'r',
                'expenses-widgets-approved-expenses' => 'r',
            ],
            'manager' => [
                'expenses-widgets-pending-expenses' => 'r',
                'expenses-widgets-approved-expenses' => 'r',
            ],
            'employee' => [
                'expenses-widgets-expenses-amounts' => 'r',
                'expenses-widgets-expenses-insights' => 'r',
            ],
        ];

        $this->attachPermissionsByRoleNames($roles);
    }

    public function deleteOldWidgets()
    {
        Log::channel('stderr')->info('Deleting old widgets...');

        // Delete old widgets
        $old_widgets = [
            'Modules\\Expenses\\Widgets\\ExpenseClaimStatuses',
            'Modules\\Expenses\\Widgets\\ExpenseClaimSums',
            'Modules\\Expenses\\Widgets\\ExpenseClaimsApproved',
            'Modules\\Expenses\\Widgets\\ExpenseClaimsOpened',
            'Modules\\Expenses\\Widgets\\ExpenseClaimsPaid',
            'Modules\\Expenses\\Widgets\\PaymentsAmountReceivedForClaims',
            'Modules\\Expenses\\Widgets\\PaymentsAmountToBePaidForClaims',
            'Modules\\Expenses\\Widgets\\PaymentsReceivedForClaims',
            'Modules\\Expenses\\Widgets\\TotalClaimsAmount',
        ];

        DB::transaction(function () use ($old_widgets) {
            DB::table('widgets')->whereIn('class', $old_widgets)->delete();
        });

        Log::channel('stderr')->info('Old widgets deleted.');
    }

    public function updateCompanies()
    {
        Log::channel('stderr')->info('Updating companies...');

        $current_company_id = company_id();

        $company_ids = Module::allCompanies()->alias(static::ALIAS)->pluck('company_id');

        foreach ($company_ids as $company_id) {
            Log::channel('stderr')->info('Updating company: ' . $company_id);

            $company = Company::find($company_id);

            if (! $company instanceof Company) {
                continue;
            }

            $company->makeCurrent();

            $this->createNewWidgets();

            Log::channel('stderr')->info('Company updated: ' . $company_id);
        }

        company($current_company_id)->makeCurrent();

        Log::channel('stderr')->info('Companies updated.');
    }

    public function createNewWidgets()
    {
        // Create fresh widgets for admin roles
        company()->users()->each(function ($user) {
            if (!$user->hasRole('admin') && !$user->hasRole('manager')) {
                return;
            }

            $dashboard = $user->dashboards()->where([
                'company_id' => company_id(),
                'name' => trans('employees::general.hr'),
                'enabled' => 1,
            ])->first();

            if ($dashboard) {
                $widgets = [
                    'Modules\Expenses\Widgets\PendingExpenses',
                    'Modules\Expenses\Widgets\ApprovedExpenses',
                ];

                $sort = $dashboard->widgets()->max('sort') + 1;

                foreach ($widgets as $class_name) {
                    $class = new $class_name();

                    $this->dispatch(new CreateWidget([
                        'company_id' => company_id(),
                        'dashboard_id' => $dashboard->id,
                        'class' => $class_name,
                        'name' => $class->getDefaultName(),
                        'settings' => $class->getDefaultSettings(),
                        'sort' => $sort,
                        'created_from' => $this->getSourceName(),
                        'created_by' => user_id(),
                    ]));

                    $sort++;
                }
            }
        });

        // Create fresh widgets for employee roles
        company()->users()->each(function ($user) {
            if (!$user->hasRole('employee')) {
                return;
            }

            $dashboard = $user->dashboards()->where([
                'company_id' => company_id(),
                'name' => trans('employees::general.hr'),
                'enabled' => 1,
            ])->first();

            if ($dashboard) {
                $widgets = [
                    'Modules\Expenses\Widgets\ExpensesAmounts',
                    'Modules\Expenses\Widgets\ExpensesInsights',
                ];

                $sort = $dashboard->widgets()->max('sort') + 1;

                foreach ($widgets as $class_name) {
                    $class = new $class_name();

                    $this->dispatch(new CreateWidget([
                        'company_id' => company_id(),
                        'dashboard_id' => $dashboard->id,
                        'class' => $class_name,
                        'name' => $class->getDefaultName(),
                        'settings' => $class->getDefaultSettings(),
                        'sort' => $sort,
                        'created_from' => $this->getSourceName(),
                        'created_by' => user_id(),
                    ]));

                    $sort++;
                }
            }
        });
    }

    public function deleteOldFiles()
    {
        $files = [
            'Widgets/ExpenseClaimStatuses.php',
            'Widgets/ExpenseClaimSums.php',
            'Widgets/ExpenseClaimsApproved.php',
            'Widgets/ExpenseClaimsOpened.php',
            'Widgets/ExpenseClaimsPaid.php',
            'Widgets/PaymentsAmountReceivedForClaims.php',
            'Widgets/PaymentsAmountToBePaidForClaims.php',
            'Widgets/PaymentsReceivedForClaims.php',
            'Widgets/TotalClaimsAmount.php',
            'Http/Livewire/Notifications/PendingExpenseClaims.php',
            'Http/ViewComposers/ShowPendingExpenseClaimsNotifications.php',
            'Listeners/ShowInSettingsPage.php',
            'Resources/views/livewire/notifications/pending_expense_claims.blade.php',
            'Resources/views/partials/notifications/pending_expense_claims.blade.php',
        ];

        $directories = [
            'Http/Livewire/Notifications',
            'Http/Livewire',
            'Resources/views/livewire/notifications',
            'Resources/views/livewire',
            'Resources/views/partials/notifications',
        ];

        foreach ($files as $file) {
            File::delete(base_path('modules/Expenses/' . $file));
        }

        foreach ($directories as $directory) {
            File::deleteDirectory(base_path('modules/Expenses/' . $directory));
        }
    }
}
