<?php

namespace Modules\Assets\Listeners\Update;

use App\Abstracts\Listeners\Update as Listener;
use App\Events\Install\UpdateFinished;
use Illuminate\Support\Facades\File;

class Version200 extends Listener
{
    const ALIAS = 'assets';

    const VERSION = '2.0.0';

    public function handle(UpdateFinished $event)
    {
        if ($this->skipThisUpdate($event)) {
            return;
        }

        File::deleteDirectory(base_path('modules/Assets/Resources/assets/img/empty_pages'));
        File::delete(base_path('modules/Assets/Resources/views/partials/employee/tab.blade.php'));
    }
}
