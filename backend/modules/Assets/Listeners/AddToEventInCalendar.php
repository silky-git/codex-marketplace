<?php

namespace Modules\Assets\Listeners;

use App\Traits\Modules;
use Date;
use Modules\Assets\Models\Allotment;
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
        if (! $this->moduleIsEnabled('assets') || ! $this->moduleIsEnabled('calendar')) {
            return;
        }

        if (! user()->canAny('read-assets-assets')) {
            return;
        }

        $allotments = Allotment::collect();

        foreach ($allotments as $item) {
            $date = Date::parse($item->given_date)->format('Y-m-d');

            $name = $item->asset->name . ': ' . $item->employee->name . ' (' . trans('assets::allotments.given_date') . ')';

            $event->calendar->events[] = [
                'title' => $name,
                'start' => $date,
                'type' => 'assets',
                'id' => $item->asset->id,
                'backgroundColor' => '#d7d8cc',
                'borderColor' => '#d7d8cc',
                'extendedProps' => [
                    'show' => route('assets.assets.show', $item->asset->id),
                    'edit' => route('assets.assets.edit', $item->asset->id),
                    'description' => trans('calendar::general.event_description', ['url' => route('assets.assets.show', $item->asset->id), 'name' => $name]),
                    'date' => $date
                ],
            ];

            if (! isset($item->return_date)) {
                return;
            }

            $date = Date::parse($item->return_date)->format('Y-m-d');

            $name = $item->asset->name . ': ' . $item->employee->name . ' (' . trans('assets::allotments.return_date') . ')';

            $event->calendar->events[] = [
                'title' => $name,
                'start' => $date,
                'type' => 'assets',
                'id' => $item->asset->id,
                'backgroundColor' => '#ffa355',
                'borderColor' => '#ffa355',
                'extendedProps' => [
                    'show' => route('assets.assets.show', $item->asset->id),
                    'edit' => route('assets.assets.edit', $item->asset->id),
                    'description' => trans('calendar::general.event_description', ['url' => route('assets.assets.show', $item->asset->id), 'name' => $name]),
                    'date' => $date
                ],
            ];
        }
    }
}
