<?php

namespace App\Console\Commands;

use App\Models\Common\Company;
use Artisan;
use Illuminate\Console\Command;

class AddCustomReportsOFModules extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'custom:report-all {company}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Install all Custom Reports modules  at once.';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $this->company = $this->argument('company');

        company($this->company)->makeCurrent();

        $core_modules = ['offline-payments', 'paypal-standard'];

        $modules = module()->all();

        foreach ($modules as $module) {
            $alias = str($module->getAlias())->studly()->toString();
            $this->line('Installing: ' . $alias);
            if (class_exists("\Modules\\$alias\Database\Seeds\CustomReports")){
                Artisan::call('company:seed', [
                    'company' => company_id(),
                    '--class' => "\Modules\\$alias\Database\Seeds\CustomReports",
                ]);
            }


            $this->line('custom reports in : ' . $alias . ' module added Successfully');
        }
    }
}
