<?php

namespace Modules\Shopify\Listeners\Update;

use App\Abstracts\Listeners\Update as Listener;
use App\Events\Install\UpdateFinished;
use Illuminate\Support\Facades\File;

class Version2119 extends Listener
{
    const ALIAS = 'shopify';

    const VERSION = '2.1.19';

    /**
     * Handle the event.
     *
     * @param  $event
     * @return void
     */
    public function handle(UpdateFinished $event)
    {
        if ($this->skipThisUpdate($event)) {
            return;
        }

        File::delete(base_path('modules/Shopify/Jobs/UpdateDocument.php'));
    }
}
