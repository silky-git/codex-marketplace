<?php

namespace Modules\Salesperson\Listeners;

use App\Traits\Modules;
use App\Events\Report\RowsShowing;
use App\Events\Report\GroupShowing;
use App\Events\Report\GroupApplying;
use Modules\Salesperson\Models\Salesperson;
use App\Abstracts\Listeners\Report as Listener;

class AddSalespersonToReports extends Listener
{
    use Modules;

    /**
     * Handle group showing event.
     *
     * @param  $event
     * @return void
     */
    public function handleGroupShowing(GroupShowing $event)
    {
        if (! $this->moduleIsEnabled('salesperson')) {
            return;
        }

        if ($this->skipThisClass($event)) {
            return;
        }

        $event->class->groups['item'] = trans_choice('salesperson::general.name', 1);
    }

        /**
     * Handle group applying event.
     *
     * @param  $event
     * @return void
     */
    public function handleGroupApplying(GroupApplying $event)
    {
        if (! $this->moduleIsEnabled('salesperson')) {
            return;
        }

        if ($this->skipThisClass($event)) {
            return;
        }

        $event->model->item_id = 0;

        if (!in_array($event->model->getTable(), ['contacts'])) {
            return;
        }

        $event->model->item_id = $event->model->items()->pluck('item_id')->first();
    }

    /**
     * Handle rows showing event.
     *
     * @param  $event
     * @return void
     */
    public function handleRowsShowing(RowsShowing $event)
    {
        if (!$this->moduleIsEnabled('salesperson')) {
            return;
        }

        $rows = [];

        $salespersons = Salesperson::where('position_id', setting('salesperson.default_position'))->get();

        foreach ($salespersons as $salesperson) {
            $document_status = $salesperson->document->status;

            if ($document_status == 'draft' || $document_status == 'canceled') {
                break;
            }

            $rows += [$salesperson->employee->contact->name => $salesperson->employee->contact->name];
        }

        $this->setRowNamesAndValues($event, $rows);
    }
}
