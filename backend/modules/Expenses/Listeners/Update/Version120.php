<?php

namespace Modules\Expenses\Listeners\Update;

use App\Abstracts\Listeners\Update as Listener;
use App\Events\Install\UpdateFinished;
use App\Traits\Jobs;
use App\Traits\Permissions;
use Illuminate\Support\Facades\Artisan;

class Version120 extends Listener
{
    use Jobs, Permissions;

    const ALIAS = 'expenses';

    const VERSION = '1.2.0';

    public function handle(UpdateFinished $event): void
    {
        if ($this->skipThisUpdate($event)) {
            return;
        }

        $this->seedEmailTemplates();
    }

    protected function seedEmailTemplates()
    {
        Artisan::call('company:seed', [
            'company' => company_id(),
            '--class' => 'Modules\Expenses\Database\Seeds\EmailTemplates',
        ]);
    }
}
