<?php

namespace App\Console\Commands;

use App\Jobs\Common\CreateReport;
use App\Models\Common\Report;
use Database\Seeds\SampleData as SampleDataSeeder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class InsertReportIntoDataBase extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'report-data:seed {name} {company} {path}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Seed for sample data';

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {

            $array=[
                'company_id'        => $this->argument('company'),
                'class'             => $this->argument('path'),
                'name'              => $this->argument('name'),
                'description'       => $this->argument('name'),
            ];

            $array['settings'] = ['period' => 'monthly', 'chart' => 'line'];

            $report=dispatch(New CreateReport($array));
            if ($report){
                $this->line('Data Inserted Successfully');
            }else{
                $this->line('Report Dos Not Created Successfully');
            }


    }
}
