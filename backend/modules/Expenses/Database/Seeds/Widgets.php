<?php

namespace Modules\Expenses\Database\Seeds;

use App\Abstracts\Model;
use App\Models\Common\Company;
use App\Models\Common\Dashboard;
use App\Models\Common\Widget;
use App\Traits\Sources;
use Illuminate\Database\Seeder;

class Widgets extends Seeder
{
    use Sources;

    private $company_id;

    public function run()
    {
        Model::unguard();

        $this->create();

        Model::reguard();
    }

    private function create()
    {
        $this->company_id = $this->command->argument('company');

        Company::find($this->company_id)->users()->each(function ($user) {
            if ($user->cannot('read-admin-panel')) {
                return;
            }

            $dashboard = $user->dashboards()->where([
                'company_id' => $this->company_id,
                'name' => trans('employees::general.hr'),
                'enabled' => 1,
            ])->first();

            if ($dashboard) {
                $this->createWidgets($dashboard);
            }
        });
    }

    private function createWidgets(Dashboard $dashboard)
    {
        $widgets = [
            'Modules\Expenses\Widgets\PendingExpenses',
            'Modules\Expenses\Widgets\ApprovedExpenses',
            'Modules\Expenses\Widgets\OutstandingExpenses',
        ];

        $sort = $dashboard->widgets()->count() + 1;

        foreach ($widgets as $class_name) {
            $class = new $class_name();

            Widget::create([
                'company_id'   => $this->company_id,
                'dashboard_id' => $dashboard->id,
                'class'        => $class_name,
                'name'         => $class->getDefaultName(),
                'settings'     => $class->getDefaultSettings(),
                'sort'         => $sort,
                'created_from' => $this->getSourceName(),
                'created_by'   => user_id(),
            ]);

            $sort++;
        }
    }
}
