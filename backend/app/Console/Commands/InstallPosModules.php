<?php

namespace App\Console\Commands;

use App\Models\Module\Module;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

use Illuminate\Console\ConfirmableTrait;

class InstallPosModules extends Command
{
    use ConfirmableTrait;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'pos:install {company} {--modules=} {--force}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Install moduels for POS ';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {

        if (! $this->confirmToProceed()) {
            return 1; // cancelled
        }

        $company = $this->argument('company');
        $moduleOtions = $this->option('modules');

        $AllModules = array_keys(module()->all());

        $modules = explode(",", $moduleOtions);

        $default_modules = ['inventory', 'pos', 'credit-debit-notes'];

        $modules = array_filter(array_merge($default_modules, $modules));

        foreach ($modules as $alias) {

            if (!in_array($alias, $AllModules)) {
                continue;
            }

            $module = Module::where('company_id', $company)->where('alias', $alias)->first();

            $alias = $module ? $module->alias : $alias;

            $this->line('Installing: ' . $alias);

            Artisan::call('module:install', [
                'alias'     => $alias,
                'company'   => $company,
            ]);

            $this->line('Installed: ' . $alias);
        }
    }
}
