<?php

namespace Database\Seeds;

use App\Traits\Jobs;
use App\Abstracts\Model;
use App\Models\Auth\User;
use App\Models\Common\Widget;
use Illuminate\Database\Seeder;
use App\Models\Common\Dashboard;
use App\Models\Auth\UserDashboard;
use App\Jobs\Common\CreateDashboard;

class Dashboards extends Seeder
{
    use Jobs;

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $this->create();
        $this->updateWidgetsNames();

        Model::reguard();
    }

    private function create()
    {
        $user_id = $this->command->argument('user');
        $company_id = $this->command->argument('company');

        $this->dispatch(new CreateDashboard([
            'company_id' => $company_id,
            'name' => [
                'en-GB' => trans_choice('general.dashboards', 1, [], 'en-GB'),
                'ar-SA' => trans_choice('general.dashboards', 1, [], 'ar-SA'),
                'ko-KR' => trans_choice('general.dashboards', 1, [], 'ko-KR')
            ],
            'custom_widgets' => [
                'App\Widgets\Receivables',
                'App\Widgets\Payables',
                'App\Widgets\CashFlow',
                'App\Widgets\ProfitLoss',
                'App\Widgets\ExpensesByCategory',
                'App\Widgets\AccountBalance',
                'App\Widgets\BankFeeds',
            ],
            'users' => $user_id,
            'created_from' => 'core::seed',
        ]));
    }

    private function updateWidgetsNames(){

        $user_id = $this->command->argument('user');
        $dashboards = UserDashboard::where('user_id', $user_id)->get();

        $company_id = $this->command->argument('company');
        $widgets = Widget::where('company_id', $company_id)->whereIn('dashboard_id', $dashboards->pluck('dashboard_id'))->get();

        foreach ($widgets as $widget) {
            $lower  = strtolower($widget->name);
            $transKey = str_replace(' ', '_', str_replace('widgets.', '', $lower));
            $widget->name =
            [
                'en-GB' => trans( 'widgets.' . $transKey, [], 'en-GB'),
                'ar-SA' => trans( 'widgets.' . $transKey, [], 'ar-SA'),
                'ko-KR' => trans( 'widgets.' . $transKey, [], 'ko-KR'),
            ];
            $widget->save();
        }
    }
}
