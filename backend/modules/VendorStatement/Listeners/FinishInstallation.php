<?php

namespace Modules\VendorStatement\Listeners;

use App\Events\Module\Installed as Event;
use App\Models\Setting\EmailTemplate;
use App\Traits\Permissions as Helper;
use Modules\VendorStatement\Notifications\SendStatement;

class FinishInstallation
{
    use Helper;

    /**
     * Handle the event.
     *
     * @param Event $event
     *
     * @return void
     */
    public function handle(Event $event)
    {
        if ($event->alias != 'vendor-statement') {
            return;
        }

        $this->seedPermissions();
        $this->seedTemplates();
    }

    protected function seedPermissions()
    {
        $this->attachPermissionsToAdminRoles(['vendor-statement-statement' => 'c,r,u,d',]);
    }

    public function seedTemplates()
    {
        EmailTemplate::create(
            [
                'company_id' => company_id(),
                'alias' => 'statement_remind_vendor',
                'class' => SendStatement::class,
                'name' => 'vendor-statement::settings.statement.remind_vendor',
                'subject' => trans('vendor-statement::email_templates.statement_remind_vendor.subject'),
                'body' => trans('vendor-statement::email_templates.statement_remind_vendor.body'),
            ]
        );
    }

}

