<?php

namespace Modules\Employees\Jobs\Department;

use App\Abstracts\Job;
use Modules\Employees\Models\Department;

class DeleteDepartment extends Job
{
    protected $department;

    public function __construct(Department $department)
    {
        $this->department = $department;
    }

    public function handle(): bool
    {
        $this->authorize();

        $this->department->delete();

        return true;
    }

    public function authorize()
    {
        if ($relationships = $this->getRelationships()) {
            $message = trans('messages.warning.deleted', ['name' => $this->department->name, 'text' => implode(', ', $relationships)]);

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
