<?php

namespace Modules\Expenses\Http\Requests;

use App\Http\Requests\Document\Document;
use Illuminate\Support\Str;

class ExpenseClaim extends Document
{
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'employee_contact_id'  => 'required|nullable|integer',
            'reimburse'            => 'boolean',
            'items.*.expense_date' => 'required|date_format:Y-m-d',
        ]);
    }

    public function messages(): array
    {
        return array_merge(parent::messages(), [
            'employee_contact_id.required' => trans('validation.required', ['attribute' => Str::lower(trans_choice('employees::general.employees', 1))]),
            'items.*.expense_date.required'   => trans('validation.required', ['attribute' => Str::lower(trans('expenses::expense_claims.expense_date'))]),
        ]);
    }
}
