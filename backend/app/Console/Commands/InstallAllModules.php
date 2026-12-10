<?php

namespace App\Console\Commands;

use App\Models\Common\Company;
use Artisan;
use Illuminate\Console\Command;

class InstallAllModules extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'module:install-all {company} {locale=en-GB}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Install all modules at once.';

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
        $this->locale = $this->argument('locale');
        company($this->company)->makeCurrent();

        $core_modules = ['offline-payments', 'paypal-standard'];

        $modules = module()->all();

        foreach ($modules as $module) {
            $alias = $module->getAlias();
            $this->line('Installing: ' . $alias);

            if (in_array($alias, $core_modules)) {
                continue;
            }

            Artisan::call('module:install', [
                'alias'     => $alias,
                'company'   => $this->company,
                'locale'    => $this->locale
            ]);

            $this->line('Installed: ' . $alias);
        }
    }
}
