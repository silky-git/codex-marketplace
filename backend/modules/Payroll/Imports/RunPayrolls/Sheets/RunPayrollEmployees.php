<?php

namespace Modules\Payroll\Imports\RunPayrolls\Sheets;

use App\Abstracts\Import;
use App\Models\Common\Contact;
use Modules\Employees\Models\Employee;
use Modules\Payroll\Models\RunPayroll\RunPayroll;
use Modules\Payroll\Models\RunPayroll\RunPayrollEmployee as Model;
use Modules\Payroll\Http\Requests\RunPayroll\PayrollEmployees as Request;


class RunPayrollEmployees extends Import
{
    public function model(array $row): Model
    {
        return new Model($row);
    }

    public function map($row): array
    {
        $row  = parent::map($row);

        $contact_id = Contact::name($row['employee_name'])->pluck('id')->first();
        $employee_id = Employee::where('contact_id', $contact_id)->pluck('id')->first();

        if (!$employee_id) {
            return [];
        }


        $run_payroll = RunPayroll::where('name', $row['run_payroll_number'])->first();


        if (!$run_payroll) {
            return [];
        }

        $row['employee_id'] = $employee_id;
        $row['run_payroll_id'] = $run_payroll->id;
        $row['pay_calendar_id'] = $run_payroll->pay_calendar_id;
        $row['salary'] = $row['salary'] ?? 0;
        $row['benefit'] = $row['benefit'] ?? 0;
        $row['deduction'] = $row['deduction'] ?? 0;
        $row['total'] = $row['total'] ?? 0;

        return $row;
    }

    public function rules(): array
    {
        $rules = array_merge((new Request())->rules());

        return $rules;
    }
}
