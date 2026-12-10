<?php

namespace Modules\AgedReceivablesPayables\Listeners;

use App\Events\Module\Installed as Event;
use App\Models\Common\Report;
use App\Traits\Permissions;
use Modules\AgedReceivablesPayables\Reports\AgedPayables;
use Modules\AgedReceivablesPayables\Reports\AgedReceivables;

class FinishInstallation
{
    use Permissions;

    public $alias = 'aged-receivables-payables';

    /**
     * Handle the event.
     *
     * @param Event $event
     *
     * @return void
     */
    public function handle(Event $event)
    {
        if ($event->alias != $this->alias) {
            return;
        }

        $this->seedReports();
        $this->updatePermissions();
    }

    protected function seedReports()
    {
        Report::firstOrCreate([
            'company_id' => company_id(),
            'class' => AgedPayables::class,
        ], [
            'name' => [
                'ar-SA' => trans('aged-receivables-payables::general.aged-payables', [], 'ar-SA'),
                'en-GB' => trans('aged-receivables-payables::general.aged-payables', [], 'en-GB'),
                'ko-KR' => trans('aged-receivables-payables::general.aged-payables', [], 'ko-KR'),
            ],
            'description' => [
                'ar-SA' => trans('aged-receivables-payables::general.aged-payables-desc', [], 'ar-SA'),
                'en-GB' => trans('aged-receivables-payables::general.aged-payables-desc', [], 'en-GB'),
                'ko-KR' => trans('aged-receivables-payables::general.aged-payables-desc', [], 'ko-KR'),
            ],
            'settings' => [
                'include_upcoming' => 'yes',
                'as_of' => date('Y-m-d')
            ],
            'created_from' => 'module::seed'
        ]);

        Report::firstOrCreate([
            'company_id' => company_id(),
            'class' => AgedReceivables::class,
        ], [
            'name' => [
                'ar-SA' => trans('aged-receivables-payables::general.aged-receivables', [], 'ar-SA'),
                'en-GB' => trans('aged-receivables-payables::general.aged-receivables', [], 'en-GB'),
                'ko-KR' => trans('aged-receivables-payables::general.aged-receivables', [], 'ko-KR'),
            ],
            'description' => [
                'ar-SA' => trans('aged-receivables-payables::general.aged-receivables-desc', [], 'ar-SA'),
                'en-GB' => trans('aged-receivables-payables::general.aged-receivables-desc', [], 'en-GB'),
                'ko-KR' => trans('aged-receivables-payables::general.aged-receivables-desc', [], 'ko-KR'),
            ],
            'settings' => [
                'include_upcoming' => 'yes',
                'as_of' => date('Y-m-d')
            ],
            'created_from' => 'module::seed'
        ]);
    }

    protected function updatePermissions()
    {
        //read-aged-receivables-payables-reports-aged-receivables
        // c=create, r=read, u=update, d=delete

    }
}
