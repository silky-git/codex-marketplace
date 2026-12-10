<?php

namespace Modules\Assets\Jobs;

use App\Abstracts\Job;
use App\Models\Common\Contact;
use Modules\Assets\Events\AllotmentCreated;
use Modules\Assets\Models\Allotment;
use Modules\Employees\Models\Employee;

class CreateAllotment extends Job
{
    protected $request;

    public function __construct($request)
    {
        $this->request = $this->getRequestInstance($request);
    }

    public function handle(): Allotment
    {
        $this->prepareRequest();

        $allotment = Allotment::create($this->request->all());

        event(new AllotmentCreated($allotment));

        return $allotment;
    }

    protected function prepareRequest()
    {
        $this->request['employee_id'] = Employee::where('contact_id', $this->request['employee_contact_id'])->pluck('id')->first();
        $this->request['employee_name'] = Contact::find($this->request['employee_contact_id'])->name;
    }
}
