<?php

namespace Modules\Expenses\Jobs;

use App\Abstracts\Job;
use App\Models\Document\Document;
use Modules\Employees\Models\Employee;
use Modules\Expenses\Events\ExpenseClaimDetailsUpdated;
use Modules\Expenses\Events\ExpenseClaimDetailsUpdating;

class UpdateExpenseClaimDetails extends Job
{
    protected $expense_claim;

    protected $expense_claim_details;

    protected $request;

    public function __construct(Document $expense_claim, $request)
    {
        $this->expense_claim = $expense_claim;
        $this->request = $this->getRequestInstance($request);
    }

    public function handle()
    {
        $employee_id = Employee::where('contact_id', $this->request['employee_contact_id'])->pluck('id')->first();

        $details = [
            'employee_id' => $employee_id,
            'approver_id' => $this->request['approver_user_id'],
            'reimburse'   => $this->request['reimburse'],
        ];

        event(new ExpenseClaimDetailsUpdating($this->expense_claim, $this->request));

        $this->expense_claim_details = $this->expense_claim->details()->updateOrCreate(
            [
                'company_id' => $this->expense_claim->company_id,
            ],
            $details
        );

        event(new ExpenseClaimDetailsUpdated($this->expense_claim_details, $this->request));

        return $this->expense_claim_details;
    }
}
