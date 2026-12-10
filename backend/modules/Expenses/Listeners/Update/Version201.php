<?php

namespace Modules\Expenses\Listeners\Update;

use App\Abstracts\Listeners\Update as Listener;
use App\Events\Install\UpdateFinished;
use App\Traits\Jobs;
use App\Traits\Permissions;
use App\Traits\Sources;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class Version201 extends Listener
{
    use Jobs, Permissions, Sources;

    const ALIAS = 'expenses';

    const VERSION = '2.0.1';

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

        $this->updateWidgets();
    }

    public function updateWidgets()
    {
        Log::channel('stderr')->info('Updating widgets...');

        $settings = [
            'width' => 'w-full lg:w-1/3 px-12 my-8',
        ];

        DB::transaction(function () use ($settings) {
            DB::table('widgets')
                ->where('class', 'Modules\\Expenses\\Widgets\\OutstandingExpenses')
                ->update(['settings' => $settings]);
        });

        Log::channel('stderr')->info('Widgets updated...');
    }
}
