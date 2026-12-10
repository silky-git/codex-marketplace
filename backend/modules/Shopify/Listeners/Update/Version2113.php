<?php

namespace Modules\Shopify\Listeners\Update;

use App\Abstracts\Listeners\Update as Listener;
use App\Events\Install\UpdateFinished;
use Illuminate\Support\Facades\File;

class Version2113 extends Listener
{
    const ALIAS = 'shopify';

    const VERSION = '2.1.13';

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
        
        $files = [
            'Jobs/CreateItem.php',
            'Jobs/UpdateItem.php',
        ];

        foreach ($files as $file) {
            File::delete(base_path('modules/Shopify/' . $file));
        }
    }
}
