<?php

namespace Modules\Salesperson\Observers;

use App\Models\Document\Document as Model;
use App\Traits\Modules;
use Modules\Salesperson\Models\Salesperson;

class Document
{
    use Modules;

    public function created(Model $document)
    {
        if (!$this->moduleIsEnabled('salesperson')) {
            return;
        }

        $request = request();

        if ($request->routeIs('invoices.store') && !empty($request->get('employee_id'))) {
            Salesperson::create([
                'company_id' => company_id(),
                'document_id' => $document->id,
                'employee_id' => $request->get('employee_id'),
                'position_id' => setting('salesperson.default_position')
            ]);
        }
    }

    public function saved(Model $document)
    {
        if (!$this->moduleIsEnabled('salesperson')) {
            return;
        }

        $method = request()->getMethod();

        if ($method == 'PATCH') {
            $this->updated($document);
        }
    }

    /**
     * Listen to the created event.
     *
     * @param  Model $document
     *
     * @return void
     */
    public function updated(Model $document)
    {
        if (!$this->moduleIsEnabled('salesperson')) {
            return;
        }

        $request = request();

        if ($request->routeIs('invoices.update') && !empty($request->get('employee_id'))) {
            Salesperson::where('document_id', $document->id)->update([
                'employee_id' => $request->get('employee_id'),
                'position_id' => setting('salesperson.default_position')
            ]);
        }
    }

    /**
     * Listen to the deleted event.
     *
     * @param  Model $document
     *
     * @return void
    */
    public function deleted(Model $document)
    {
        if (!$this->moduleIsEnabled('salesperson')) {
            return;
        }

        Salesperson::where('document_id', $document->id)->delete();
    }
}
