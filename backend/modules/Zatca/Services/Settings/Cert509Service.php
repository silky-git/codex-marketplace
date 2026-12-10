<?php

namespace Modules\Zatca\Services\Settings;

use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Modules\Zatca\Helpers\ConfigHelper;
use Modules\Zatca\Models\ZatcaSettingKey;
use Modules\Zatca\Actions\PostRequestAction;

class Cert509Service
{
    /**
     * is in production mode.
     *
     * @var bool
     */
    protected $isProduction;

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
    }


    /**
     * generate the certificate 509 & other data.
     *
     * @param  object $settings
     * @return void
     */
    public function generate(object &$settings): void
    {
        $this->isProduction = ConfigHelper::isProduction();


        if ($this->isProduction) {

            $this->handleProductionMode($settings);
        } else {

            $this->handleComplianceMode($settings);
        }
    }

    /**
     * when production mode.
     *
     * @param  object $settings
     * @return void
     */
    public function handleProductionMode(object &$settings): void
    {
        if (!empty($settings->cert_compliance) && !empty($settings->secret_compliance) && !empty($settings->csid_id_compliance)) {
            $this->setCert509('production', $settings);
        } else {
            $this->setCert509('compliance', $settings);
        }
    }

    /**
     * when test mode.
     *
     * @param  object $settings
     * @return void
     */
    public function handleComplianceMode(object &$settings): void
    {
        if (!empty($settings->cert_compliance) && !empty($settings->secret_compliance) && !empty($settings->csid_id_compliance)) {
            $this->setCert509('production', $settings);
        } else {
            $this->setCert509('compliance', $settings);
        }
    }

    /**
     * set certificate 509 data.
     *
     * @param  string $type     production|compliance
     * @param  object $settings
     * @return array
     */
    protected function setCert509(string $type, object &$settings): void
    {

        $method = 'POST';
        $is_renewal = false;
        if (!empty($settings->pcsid_generated_date) && !empty($settings->cert_production)) {
            $generated_date = Carbon::parse($settings->pcsid_generated_date)->addYear(5);
            if ($generated_date->isPast()) {
                $method = 'PUT';
                $is_renewal = true;
            }
        }

        $data       = $this->getPostData($type, $settings, $is_renewal);

        $headers    = $this->getHeaders();

        $route      = $this->getRoute($type);

        $USERPWD    = $this->getUSERPWD($type, $settings);


        $response   = (new PostRequestAction)->handle($route, $data, $headers, $USERPWD, $method);


        $settings->{"cert_{$type}"}     = $response['binarySecurityToken'];

        $settings->{"secret_{$type}"}   = $response['secret'];

        $settings->{"csid_id_{$type}"}  = $response['requestID'];



        Log::info("Cert509Service::setCert509", [
            'response' => $response,
            'settings' => $settings
        ]);

        // dd($response, $data, $headers, $USERPWD,$settings);

    }

    /**
     * get post data of request.
     *
     * @param  string $type     production|compliance
     * @param  object $settings
     * @return array
     */
    protected function getPostData(string $type, object $settings,$is_renewal = false): array
    {

        if ($type == 'production' && !$is_renewal) {

            return [
                'compliance_request_id' => $settings->csid_id_compliance
            ];
        }

        // die($settings->csr);

        return [
            'csr' => $settings->csr
        ];
    }

    /**
     * get headers of request.
     *
     * @return array
     */
    protected function getHeaders(): array
    {
        return [
            'Accept: application/json',
            'Content-Type: application/json',
            'OTP: ' . $this->data->otp,
            'Accept-Version: V2'
        ];
    }

    /**
     * get route of request.
     *
     * @param  string $type
     * @return string
     */
    protected function getRoute(string $type): string
    {
        return ($type == 'production') ? '/production/csids' : '/compliance';
    }

    /**
     * get user & password for authentication.
     *
     * @param  mixed $type
     * @param  mixed $settings
     * @return string
     */
    protected function getUSERPWD(string $type, object $settings): string
    {
        $USERPWD = '';

        if ($type == 'production') {

            $USERPWD = $settings->cert_compliance . ":" . $settings->secret_compliance;
            // $USERPWD = 'TUlJQ1BUQ0NBZU9nQXdJQkFnSUdBWXp6Z0VoTk1Bb0dDQ3FHU000OUJBTUNNQlV4RXpBUkJnTlZCQU1NQ21WSmJuWnZhV05wYm1jd0hoY05NalF3TVRFd01UTXhNVFUwV2hjTk1qa3dNVEE1TWpFd01EQXdXakIxTVFzd0NRWURWUVFHRXdKVFFURVdNQlFHQTFVRUN3d05VbWw1WVdSb0lFSnlZVzVqYURFbU1DUUdBMVVFQ2d3ZFRXRjRhVzExYlNCVGNHVmxaQ0JVWldOb0lGTjFjSEJzZVNCTVZFUXhKakFrQmdOVkJBTU1IVlJUVkMwNE9EWTBNekV4TkRVdE16azVPVGs1T1RrNU9UQXdNREF6TUZZd0VBWUhLb1pJemowQ0FRWUZLNEVFQUFvRFFnQUVvV0NLYTBTYTlGSUVyVE92MHVBa0MxVklLWHhVOW5QcHgydmxmNHloTWVqeThjMDJYSmJsRHE3dFB5ZG84bXEwYWhPTW1Obzhnd25pN1h0MUtUOVVlS09Cd1RDQnZqQU1CZ05WSFJNQkFmOEVBakFBTUlHdEJnTlZIUkVFZ2FVd2dhS2tnWjh3Z1p3eE96QTVCZ05WQkFRTU1qRXRWRk5VZkRJdFZGTlVmRE10WldReU1tWXhaRGd0WlRaaE1pMHhNVEU0TFRsaU5UZ3RaRGxoT0dZeE1XVTBORFZtTVI4d0hRWUtDWkltaVpQeUxHUUJBUXdQTXprNU9UazVPVGs1T1RBd01EQXpNUTB3Q3dZRFZRUU1EQVF4TVRBd01SRXdEd1lEVlFRYURBaFNVbEpFTWpreU9URWFNQmdHQTFVRUR3d1JVM1Z3Y0d4NUlHRmpkR2wyYVhScFpYTXdDZ1lJS29aSXpqMEVBd0lEU0FBd1JRSWhBSUY4akljeHp2Q3lxVURUcDVPbXY3MlVweFBBTG1vUnl0OURZMjRqV21CUUFpQTBiYVo2WXJwcDV5SjRhaG9vb1czK09hOGtrYjMxZXZBb0hkdmdEODA2M3c9PQ==:PKoGsSwpPx236yNS7CWDojV4doe1i0W+5mPodbMEW5k=';

        }

        // echo "<pre>PWD....";
        // print_r($USERPWD);
        // echo "</pre>"; 

        return $USERPWD;
    }
}
