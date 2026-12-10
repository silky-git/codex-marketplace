<?php

namespace Modules\Salesperson\Http\ViewComposers;

use App\Traits\Modules;
use Modules\Salesperson\Models\Employee;
use Modules\Salesperson\Models\Salesperson;
use Illuminate\View\View;

class Document
{
    use Modules;
    /**
     * Bind data to the view.
     *
     * @param  View  $view
     * @return void
     */
    public function compose(View $view)
    {
        if (!$this->moduleIsEnabled('salesperson') || !$this->moduleIsEnabled('employees')) {
            return;
        }

        $employees = Employee::with('contact')->where('department_id', setting('salesperson.default_position'))->get();

        $salespersons = [];

        foreach ($employees as $employee) {
            $salespersons += [
                $employee->id  => $employee->contact->name
            ];
        }

        if ($view->getName() == 'sales.invoices.edit') {
            $document = $view->getData()['invoice'];

            $salesperson_id = Salesperson::where('document_id', $document->id)->value('employee_id');

            $employee = Employee::where('id', $salesperson_id)->first();

            if (!empty($employee)) {
                $employee = $employee->contact->name;
            }

            $view->getFactory()->startPush('order_number_input_end', view('salesperson::partials.edit', compact('salespersons', 'employee')));
        } else {
            $view->getFactory()->startPush('order_number_input_end', view('salesperson::partials.create', compact('salespersons')));
        }
    }
}
