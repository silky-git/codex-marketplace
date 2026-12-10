<?php

namespace Modules\Employees\Jobs\Department;

use App\Abstracts\Job;
use Modules\Employees\Models\Department;

class CreateDepartment extends Job
{
    protected $request;

    /**
     * Create a new job instance.
     *
     * @param  $request
     */
    public function __construct($request)
    {
        $this->request = $this->getRequestInstance($request);
    }

    /**
     * Execute the job.
     */
    public function handle(): Department
    {
        return Department::create($this->request->all());
    }
}
