<?php

namespace Modules\Zatca\Listeners;

use App\Events\Menu\AdminCreated as Event;
use App\Traits\Modules;
use App\Traits\Permissions;
use Modules\Zatca\Events\AdminMenu;

class AddToAdminMenu
{
    use Permissions, Modules;

    /**
     * Handle the event.
     *
     * @param  Event $event
     * @return void
     */
    protected $zatcaOnBoarding;
    protected $zatcainvoices;
    public function __construct()
    {

        $this->zatca= ['title' => trans_choice('zatca::general.name', 1), 'icon' => 'receipt_long'];
        $this->zatcaOnBoarding= ['title' => trans_choice('zatca::general.name', 1), 'icon' => 'receipt_long'];
        $this->zatcainvoices= ['title' => trans_choice('zatca::general.name', 1), 'icon' => 'receipt_long'];
    }
    public function handle(Event $event)
    {
        if (!$this->moduleIsEnabled('zatca')) {
            return;
        }



            $event->menu->dropdown($this->zatca['title'], function ($sub) {
                $title = trim(trans_choice('zatca::general.On-Boarding', 2));
                $sub->route('zatca.on-boarding.index', $title, [], 10, []);


                $title = trim(trans_choice('zatca::general.Invoices', 2));
                $sub->route('zatca.invoices.index', $title, [], 10, []);


                $title = trim("Logs");
                $sub->route('zatca.logs.index', $title, [], 10, []);


            }, 10, $this->zatcaOnBoarding);

        event(new AdminMenu($event->menu));
    }
}
