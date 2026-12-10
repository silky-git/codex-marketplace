<?php

namespace Modules\Expenses\Listeners;

use App\Models\Document\Document;
use App\Traits\Modules;
use Date;
use Modules\Calendar\Events\CalendarEventCreated as Event;

class AddToEventInCalendar
{
    use Modules;

    /**
     * Handle the event.
     *
     * @param  $event
     * @return void
     */
    public function handle(Event $event)
    {
        if (! $this->moduleIsEnabled('expenses') || ! $this->moduleIsEnabled('calendar')) {
            return;
        }

        if (! user()->canAny('read-expenses-expense-claims')) {
            return;
        }

        $expense_claims = Document::type('expense-claim')->get();

        foreach ($expense_claims as $item) {
            $date = $item->issued_at;

            switch ($item->status) {
                case 'approved':
                    $color = '#6da252';
                    break;

                case 'refused':
                    $color = '#ef3232';
                    break;

                case 'pending':
                    $color = '#f8be57';
                    $date = $item->due_at;
                    break;
                
                default:
                    $color = '#6CC9FF';
                    $date = $item->due_at;
                    break;
            }

            $date = Date::parse($date)->format('Y-m-d');

            $event->calendar->events[] = [
                'title' => $item->document_number,
                'start' => $date,
                'type' => 'expenses',
                'id' => $item->id,
                'backgroundColor' => $color,
                'borderColor' => $color,
                'extendedProps' => [
                    'show' => route('expenses.expense-claims.show', $item->id),
                    'edit' => route('expenses.expense-claims.edit', $item->id),
                    'description' => $item->description . trans('calendar::general.event_description', ['url' => route('expenses.expense-claims.show', $item->id), 'name' => $item->document_number]),
                    'date' => $date
                ],
            ];
        }
    }
}
