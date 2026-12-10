<?php

namespace Modules\Expenses\Http\ViewComposers;

use App\Models\Common\Company;
use Illuminate\View\View;

class AddExpensesSettingInEmployeePage
{
    public function compose(View $view)
    {
        $approver_user_id = null;

        $employee = $view->getData()['employee'] ?? null;

        if ($employee) {
            $approver_user_id = $employee->approvers->count() ? $employee->approvers->first()->id : null;
        }

        $approvers = Company::find(company_id())
            ->users()
            ->wherePermissionIs('update-expenses-approve-expense-claims')
            ->enabled()
            ->select(['id', 'name'])
            ->take(setting('default.select_limit'))
            ->orderBy('name')
            ->pluck('name', 'id');

        $view->getFactory()
            ->startPush(
                'card_salary_end',
                view('expenses::partials.employee.expenses_settings', compact('approvers', 'approver_user_id'))
            );
    }
}
