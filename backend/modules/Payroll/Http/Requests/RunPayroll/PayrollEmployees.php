<?php

namespace Modules\Payroll\Http\Requests\RunPayroll;

use App\Abstracts\Http\FormRequest as Request;

class PayrollEmployees extends Request
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'employee_id'     => 'required',
            'pay_calendar_id' => 'required',
            'run_payroll_id'  => 'required',
        ];
    }
}
