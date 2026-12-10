<?php

namespace App\Listeners\Report;

use App\Utilities\Date;
use App\Traits\DateTime;
use App\Models\Common\Contact;
use App\Events\Report\FilterShowing;
use App\Abstracts\Listeners\Report as Listener;

class AddTaxSummaryReport extends Listener
{
    use DateTime;

    public $classes = [
        'App\Reports\TaxSummaryZip',
    ];

    /**
     * Handle filter showing event.
     *
     * @param \App\Events\Report\FilterShowing $event
     * @return void
     */
    public function handleFilterShowing(FilterShowing $event)
    {
        if ($this->skipThisClass($event)) {
            return;
        }

        $event->class->filters['report_at'] = '';
        $event->class->filters['keys']['report_at'] = 'report_at';
        $event->class->filters['names']['report_at'] = trans_choice('general.reports', 1) . ' ' . trans('general.date');
        $event->class->filters['types']['report_at'] = 'date';


        $event->class->filters['customer'] = Contact::customer()->pluck('name', 'id');
        $event->class->filters['keys']['customer'] = 'customer';
        $event->class->filters['names']['customer'] = trans_choice('general.customers', 2);

        $event->class->filters['vendor'] = Contact::vendor()->pluck('name', 'id');
        $event->class->filters['keys']['vendor'] = 'vendor';
        $event->class->filters['names']['vendor'] = trans_choice('general.vendors', 2);

    }



}
