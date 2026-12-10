<?php

namespace Modules\Expenses\Jobs;

use App\Abstracts\Job;
use App\Models\Document\Document;
use Modules\Employees\Models\Employee;
use Modules\Expenses\Events\ExpenseClaimDetailsCreated;
use Modules\Expenses\Events\ExpenseClaimDetailsCreating;
use Modules\Expenses\Models\ExpenseClaimDetails;

class CreateExpenseClaimDetails extends Job
{
    protected $expense_claim;

    protected $expense_claim_details;

    protected $request;

    public function __construct(Document $expense_claim, $request)
    {
        $this->expense_claim = $expense_claim;
        $this->request = $this->getRequestInstance($request);
    }

    public function handle(): ?ExpenseClaimDetails
    {
        if (!count($this->request->all())) {
            return null;
        }

        $employee_id = Employee::where('contact_id', $this->request['employee_contact_id'])->pluck('id')->first();

        event(new ExpenseClaimDetailsCreating($this->request));

        $this->expense_claim_details = ExpenseClaimDetails::firstOrCreate(
            [
                'company_id'  => $this->expense_claim->company_id,
                'document_id' => $this->expense_claim->id,
            ],
            [
                'employee_id' => $employee_id,
                'approver_id' => $this->request['approver_user_id'],
                'reimburse'   => $this->request->input('reimburse', false),
            ]
        );

        event(new ExpenseClaimDetailsCreated($this->expense_claim_details, $this->request));


        return $this->expense_claim_details;
    }
}
