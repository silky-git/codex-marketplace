<?php

namespace Modules\Expenses\Http\ViewComposers;

use App\Models\Common\Company;
use App\Models\Common\Contact;
use Illuminate\View\View;
use Modules\Employees\Models\Employee;

class AddApproverAndEmployeeFieldsInExpenseClaim
{
    private $view;

    private $expense_claim;

    private $employee;

    public function compose(View $view)
    {
        $this->view = $view;

        $this->expense_claim = $view->getData()['expense_claim'] ?? null;

        $this->employee = $this->getEmployee();

        $this->addApproverField();
        $this->addEmployeeField();
    }

    private function getEmployee()
    {
        if ($this->expense_claim) {
            return $this->expense_claim->employee();
        }

        if ($contact = user()->contact) {
            return Employee::where('contact_id', $contact->id)->first();
        }

        return null;
    }

    private function addApproverField()
    {
        $approver_user_id = null;

        if ($this->expense_claim) {
            $approver_user_id = $this->expense_claim->approver_id;
        } elseif ($this->employee) {
            $approver_user_id = $this->employee->approvers->count() ? $this->employee->approvers->first()->id : null;
        }

        $approvers = Company::find(company_id())
            ->users()
            ->wherePermissionIs('update-expenses-approve-expense-claims')
            ->enabled()
            ->select(['id', 'name'])
            ->take(setting('default.select_limit'))
            ->orderBy('name')
            ->pluck('name', 'id');

        $this->view->getFactory()
            ->startPush(
                'due_at_input_end',
                view('expenses::partials.expense_claim.approver_field', compact('approver_user_id', 'approvers'))
            );

    }

    private function addEmployeeField()
    {
        $employee_contact_id = $this->employee ? $this->employee->contact_id : null;

        $contacts = Contact::where('type', 'employee')
            ->limit(10)
            ->orderBy('name')
            ->enabled()
            ->pluck('name', 'id');

        $this->view->getFactory()
            ->startPush(
                'due_at_input_end',
                view('expenses::partials.expense_claim.employee_field', compact('employee_contact_id', 'contacts'))
            );
    }
}
