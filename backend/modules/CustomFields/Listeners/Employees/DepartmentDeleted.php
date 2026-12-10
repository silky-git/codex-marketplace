<?php

namespace Modules\CustomFields\Listeners\Employees;

use Modules\CustomFields\Models\FieldValue;
use Modules\Employees\Models\Department;

class DepartmentDeleted
{
    /**
     * Handle the event.
     *
     * @param  object  $event
     * @return void
     */
    public function handle(Department $department)
    {
        FieldValue::record($department->id, get_class($department))->delete();
    }
}
