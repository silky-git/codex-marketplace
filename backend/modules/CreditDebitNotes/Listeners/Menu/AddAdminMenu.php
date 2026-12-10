<?php

namespace Modules\CreditDebitNotes\Listeners\Menu;

use App\Events\Menu\AdminCreated as Event;
use App\Traits\Permissions;
use App\Traits\Modules;

class AddAdminMenu
{
    use Permissions, Modules;

    public function handle(Event $event): void
    {
        $menu = $event->menu;

        // Sales -> Credit Notes
        $title = trim(trans_choice('general.sales', 2));
        if ($item = $menu->whereTitle($title)) {
            if ($this->canAccessMenuItem($title, 'read-credit-debit-notes-credit-notes')) {
                $item->url(
                    route('credit-debit-notes.credit-notes.index'),
                    trans_choice('credit-debit-notes::general.credit_notes', 2),
                    25,
                    []
                );
            }
        }

        // Purchases -> Debit Notes
        $title = trim(trans_choice('general.purchases', 2));
        if ($item = $menu->whereTitle($title)) {
            if ($this->canAccessMenuItem($title, 'read-credit-debit-notes-debit-notes')) {
                $item->url(
                    route('credit-debit-notes.debit-notes.index'),
                    trans_choice('credit-debit-notes::general.debit_notes', 2),
                    25,
                    []
                );
            }
        }


        // Sales -> Debit Notes (ZATCA)
        if ($this->moduleIsEnabled('zatca')) {
            $title = trim(trans_choice('general.sales', 2));
            $salesMenu = $menu->findBy('title', $title);
            if ($this->canAccessMenuItem($title, ['read-sales-invoices', 'read-sales-customers'])) {
                $salesMenu->child(
                    [
                        'route' => ['credit-debit-notes.sales-debit-notes.index', []],
                        'title' => trans_choice('credit-debit-notes::general.debit_notes', 2),
                        'order' => 99,
                    ]
                );
            }
        }
    }
}
