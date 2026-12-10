<?php

namespace Modules\Assets\Listeners;

use App\Traits\Modules;
use Modules\Employees\Events\AddingHRDropdown;

class ShowHRDropdown
{
    use Modules;

    public function handle(AddingHRDropdown $event)
    {
        if ($this->moduleIsDisabled('assets')) {
            return;
        }

        if (user()->can('read-assets-assets')) {
            $event->show_dropdown = true;

            return false;
        }
    }
}
