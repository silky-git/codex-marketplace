<?php

namespace Modules\CostCenters\Listeners;

use App\Events\Menu\AdminCreated as Event;
use App\Models\Module\Module;

class AddMenu
{
    /**
     * Handle the event.
     *
     * @param  Event $event
     * @return void
     */
    public function handle(Event $event)
    {
//        $module = Module::alias('cost-centers')->enabled()->first();
//
//        if (!$module) {
//            return;
//        }
//
//        $user = user();
//
//        if (!$user->can([
//            'read-cost-centers-main',
//        ])) {
//            return;
//        }
//
//        $event->menu->dropdown(trans_choice('cost-centers::general.title',1), function ($sub) use ($user) {
//            if ($user->can('read-cost-centers-main')) {
//                $sub->route('cost-centers.cost-centers.index', trans_choice('cost-centers::general.title', 2), [], 10, []);
//            }
//        }, 50, [
//            'title' => trans('cost-centers::general.name'),
//            'icon' => 'price_change',
//        ]);
    }
}
