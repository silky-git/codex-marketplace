<?php

namespace App\Listeners\Menu;

use App\Events\Menu\NewwAdminCreated as Event;
use App\Traits\Permissions;

class ShowInNewwAdmin
{
    use Permissions;

    /**
     * Handle the event.
     *
     * @param  $event
     * @return void
     */
    public function handle(Event $event)
    {
        $menu = $event->menu;

        $menu->route('plans.index', trans_choice('plans.name', 2),[],60, [ 'class' => 'mt-5']);
        $menu->route('subscriptions.index', trans('subscriptions.name'), [], 90, [ 'class' => 'mt-5']);
        

        // Operator menu
        $menu->route('super_admin.operator.index', trans('Operator'), [], 90, [ 'class' => 'mt-5']);

        // Transactions menu
        $menu->dropdown(trans_choice('super-reports.name',2), function ($sub) {
            $title = trim(trans_choice('super-reports.transactions-card-and-cash', 2));
                $sub->route('transactions-report', $title, [], 10,[]);
        }, 100, [
            'title' => trans('super-reports.name'),
            'icon' => 'donut_small',
        ]);

    }
}
