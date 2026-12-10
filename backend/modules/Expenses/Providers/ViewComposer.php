<?php

namespace Modules\Expenses\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Modules\Expenses\Http\ViewComposers\AddApprovalBlockInExpenseClaimTimeline;
use Modules\Expenses\Http\ViewComposers\AddApproverAndEmployeeFieldsInExpenseClaim;
use Modules\Expenses\Http\ViewComposers\AddEmployeeColumnInExpenseClaimList;
use Modules\Expenses\Http\ViewComposers\AddExpenseDateFieldInItemLine;
use Modules\Expenses\Http\ViewComposers\AddExpensesSettingInEmployeePage;
use Modules\Expenses\Http\ViewComposers\AddPaidByFieldInExpenseClaim;
use Modules\Expenses\Http\ViewComposers\ShowEmployeeInExpenseClaim;
use Modules\Expenses\Http\ViewComposers\ShowPendingExpenseClaimsNotifications;
use Modules\Expenses\Http\ViewComposers\Widgets\AdjustTotalExpensesWidget;
use Modules\Expenses\Http\ViewComposers\Widgets\AdjustTotalProfitWidget;

class ViewComposer extends ServiceProvider
{
    public function boot()
    {
        // Add "Expense Date" field in an item line
        View::composer(['components.documents.form.line-item'], AddExpenseDateFieldInItemLine::class);

        // Add "Approver" and "Employee" fields in an expense claim
        View::composer([
            'expenses::expense_claims.create',
            'expenses::expense_claims.edit',
        ], AddApproverAndEmployeeFieldsInExpenseClaim::class);

        View::composer(['expenses::expense_claims.show'], ShowEmployeeInExpenseClaim::class);

        // Add "Paid By" field in an expense claim
        View::composer([
            'expenses::expense_claims.create',
            'expenses::expense_claims.edit',
        ], AddPaidByFieldInExpenseClaim::class);

        // Add the approval block in an expense claim's timeline
        View::composer(['expenses::expense_claims.show'], AddApprovalBlockInExpenseClaimTimeline::class);

        // Add the "Employee" column in the expense claims table
        View::composer([
            'expenses::expense_claims.index',
            'partials.documents.index.card-table-row',
        ], AddEmployeeColumnInExpenseClaimList::class);

        // Take into account expense claims in the Total Expenses widget
        View::composer(['widgets.total_expenses'], AdjustTotalExpensesWidget::class);

        // Take into account expense claims in the Total Profit widget
        View::composer(['widgets.total_profit'], AdjustTotalProfitWidget::class);

        // Show expenses settings when creating/editing an employee
        View::composer([
            'employees::employees.create',
            'employees::employees.edit',
        ], AddExpensesSettingInEmployeePage::class);
    }
}
