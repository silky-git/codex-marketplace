<?php

namespace Modules\Expenses\Jobs;

use App\Abstracts\Job;
use Modules\Employees\Models\Employee;
use Modules\Expenses\Events\ApproverSpecified;
use Modules\Expenses\Events\ApproverSpecifying;

class SetApproverForEmployee extends Job
{
    protected $employee;

    protected $request;

    public function __construct(Employee $employee, $request)
    {
        $this->employee = $employee;
        $this->request = $this->getRequestInstance($request);
    }

    public function handle()
    {
        if (!$this->request['approver_user_id']) {
            return;
        }

        event(new ApproverSpecifying($this->employee, $this->request['approver_user_id']));

        $this->employee->approvers()->sync([$this->request['approver_user_id']]);

        event(new ApproverSpecified($this->employee, $this->request['approver_user_id']));
    }
}
