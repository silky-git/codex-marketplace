<?php

namespace Modules\Assets\Jobs;

use App\Abstracts\Job;
use App\Models\Common\Contact;
use Modules\Assets\Models\Allotment;
use Modules\Employees\Models\Employee;

class UpdateAllotment extends Job
{
    protected $allotment;

    protected $request;

    public function __construct(Allotment $allotment, $request)
    {
        $this->allotment = $allotment;
        $this->request = $this->getRequestInstance($request);
    }

    public function handle(): Allotment
    {
        $this->prepareRequest();

        $this->allotment->update($this->request->all());

        return $this->allotment;
    }

    protected function prepareRequest()
    {
        $this->request['employee_id'] = Employee::where('contact_id', $this->request['employee_contact_id'])->pluck('id')->first();
        $this->request['employee_name'] = Contact::find($this->request['employee_contact_id'])->name;
    }
}
