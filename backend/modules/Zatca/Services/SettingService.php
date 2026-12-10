<?php

namespace Modules\Zatca\Services;

use Modules\Zatca\Models\ZatcaSettingKey;
use Modules\Zatca\Services\Settings\Cert509Service;
use Modules\Zatca\Services\Settings\CnfFileService;
use Modules\Zatca\Services\Settings\KeysService;

class SettingService
{
    /**
     * the settings data of zatca.
     *
     * @var object
     */
    protected $settings;


    /**
     * the data of a tax payer.
     *
     * @var object
     */
    protected $data;

    /**
     * __construct
     *
     * @param  object $data
     * @return void
     */
    public function __construct(object $data)
    {
        $this->data = $data;
        $this->settings = ZatcaSettingKey::where('company_id', company_id())->first();
    }

    /**
     * Generates configuration, keys, and certificate.
     *
     * Steps:
     * 1. Check if settings are initialized; if not, set up.
     * 2. Generate CNF file and keys.
     * 3. Generate the X.509 certificate.
     * 4. Save settings if not already saved.
     *
     * @return object Generated settings object.
     */
    public function generate(): object
    {
        // Ensure settings are initialized
        if (empty($this->settings)) {
            $this->setUp();
            $this->generateCnfFile();
            $this->generateKeys();
        }

        // Generate the certificate
        $this->generateCert509();

        // Save settings (only if it's an Eloquent model or has a save method)
        if (!empty($this->settings) && method_exists($this->settings, 'save')) {
            $this->settings->save();
        }

        return $this->settings;
    }

    /**
     * setUp settings data of tax payer for reporting|clearance invoices.
     *
     * @return void
     */
    protected function setUp(): void
    {


        if (! isset($this->settings)) {

            $this->settings = (object) [
                'cnf'                   => null, # the cnf file
                'private_key'           => null, # the private key
                'public_key'            => null, # the public key
                'csr'                   => null, # the certificate request
                'cert_production'       => null, # the certificate 509 production
                'secret_production'     => null, # the secret production
                'csid_id_production'    => null, # the csid id production
                'cert_compliance'       => null, # the certificate 509 compliance
                'secret_compliance'     => null, # the secret compliance
                'csid_id_compliance'    => null, # the csid id compliance
            ];
        }
    }

    /**
     * generate cnf file.
     *
     * @return void
     */
    protected function generateCnfFile(): void
    {
        $this->settings->cnf = (new CnfFileService($this->data))->generate();
    }

    /**
     * generate public & private key in base64 format.
     *
     * @return void
     */
    protected function generateKeys(): void
    {
        list(

            $this->settings->private_key,

            $this->settings->public_key,

            $this->settings->csr

        ) = (new KeysService($this->data, $this->settings->cnf))->generate();
    }

    /**
     * generate certificate 509 & it's data.
     *
     * @return void
     */
    protected function generateCert509(): void
    {
        (new Cert509Service($this->data))->generate($this->settings);
    }
}
