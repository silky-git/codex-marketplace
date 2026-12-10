<?php

namespace Modules\Employees\Jobs\Department;

use App\Abstracts\Job;
use Modules\Employees\Models\Department;

class UpdateDepartment extends Job
{
    protected $department;

    protected $request;

    public function __construct(Department $department, $request)
    {
        $this->department = $department;
        $this->request = $this->getRequestInstance($request);
    }

    public function handle(): Department
    {
        $this->authorize();

        $this->department->update($this->request->all());

        return $this->department;
    }

    public function authorize()
    {
        if (($this->request['enabled'] == 0) && ($relationships = $this->getRelationships())) {
            $message = trans('messages.warning.disabled', ['name' => $this->department->name, 'text' => implode(', ', $relationships)]);

            throw new \Exception($message);
        }
    }

    public function getRelationships(): array
    {
        $rels = [
            'employees' => 'employees::general.employees',
        ];

        return $this->countRelationships($this->department, $rels);
    }
}
