<?php

namespace Modules\Zatca\Jobs;

use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Modules\Zatca\Models\ZatcaSettingKey;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class ZatcaCreateSettingKeys implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    protected $keys;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($keys)
    {
        $this->keys=$keys;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $keys=$this->keys;
        ZatcaSettingKey::updateOrCreate(['company_id'=>company_id()],[
            'cnf'                       =>              $keys->cnf,
            'private_key'               =>              $keys->private_key,
            'public_key'                =>              $keys->public_key,
            'csr'                       =>              $keys->csr,
            'cert_production'           =>              $keys->cert_production,
            'secret_production'         =>              $keys->secret_production,
            'csid_id_production'        =>              $keys->csid_id_production,
            'pcsid_generated_date'      =>              !empty($keys->cert_production) ? Carbon::now() : null,
            'cert_compliance'           =>              $keys->cert_compliance,
            'secret_compliance'         =>              $keys->secret_compliance,
            'csid_id_compliance'        =>              $keys->csid_id_compliance,
        ]);
    }
}
