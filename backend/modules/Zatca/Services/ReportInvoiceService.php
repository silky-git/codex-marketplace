<?php

namespace Modules\Zatca\Services;

use Exception;
use Modules\Zatca\Helpers\ZatcaHelper;
use Modules\Zatca\Classes\DocumentType;
use Modules\Zatca\Helpers\ConfigHelper;
use Modules\Zatca\Actions\PostRequestAction;
use Modules\Zatca\Exceptions\ZatcaResponseException;
use Modules\Zatca\Services\Invoice\HashInvoiceService;
use Modules\Zatca\Services\Invoice\SignInvoiceService;

class ReportInvoiceService
{
    /**
     * the seller data.
     *
     * @var object
     */
    protected $seller;

    /**
     * the invoice data.
     *
     * @var object
     */
    protected $invoice;

    /**
     * the client data.
     *
     * @var object
     */
    protected $client;

    /**
     * __construct
     *
     * @param  object       $seller
     * @param  object       $invoice
     * @param  object|null  $client
     * @return void
     */
    public function __construct(object $seller, object $invoice, object $client = null)
    {
        $this->seller   = $seller;

        $this->invoice  = $invoice;

        $this->client   = $client;
    }

    /**
     * share the invoice with zatca portal.
     *
     * @return array
     */
    public function reporting($documentType = DocumentType::SIMPILIFIED): array
    {
        ConfigHelper::mustAllow(['production', 'local']);

        $route = '/invoices/reporting/single';

        if(env("SHELL_REPORT", true)){
            return $this->reportByShell($route, $documentType);
        }

        return $this->report($route, $documentType);
    }

    /**
     * clearance the invoice from zatca portal.
     *
     * @return array
     */
    public function clearance($documentType = DocumentType::STANDARD): array
    {
        ConfigHelper::mustAllow(['production', 'local']);

        $route = '/invoices/clearance/single';

        if(env("SHELL_REPORT", true)){
            return $this->reportByShell($route, $documentType);
        }


        return $this->report($route, $documentType);
    }

    /**
     * test reporting the invoice from zatca portal.
     *
     * @param  string $document_type
     * @return array
     */
    public function test(string $document_type): array
    {
        ConfigHelper::mustAllow(['production', 'local']);

        $route = '/compliance/invoices';

        if(env("SHELL_REPORT", true)){
            return $this->reportByShell($route, $document_type);
        }

        return $this->report($route, $document_type);
    }

    /**
     * report the invoice to zatca.
     *
     * @param  string $route
     * @param  string $document_type
     * @return array
     */
    public function report(string $route, string $document_type): array
    {
        $calculateInvoice = $this->calculate($document_type);

        $USERPWD = $this->seller->certificate . ':' . $this->seller->secret;


        $response = (new PostRequestAction)->handle(
            $route,
            [
                'invoiceHash' => $calculateInvoice['invoiceHash'], # hashed invoice in base64 format
                'uuid' => $this->invoice->invoice_uuid,
                'invoice' => $calculateInvoice['clearedInvoice'], # signed invoice in base64 format
            ],
            [
                'Content-Type: application/json',
                'Accept-Language: en',
                'Accept-Version: V2',
                'Clearance-Status: 1'
            ],
            $USERPWD
        );

        return array_merge($response, $calculateInvoice);
    }

    /**
     * calculate the invoice of zatca.
     *
     * @param  string $document_type
     * @return array
     */
    public function calculate(string $document_type): array
    {
        $xml = new ZatcaHelper($this->seller, $this->invoice, $this->client);
        $xml = $xml->getSignedInvoice($document_type);
        // die($invoiceHash);

        return [
            'invoiceHash'       => $xml['invoiceHash'],
            'clearedInvoice'    => $xml['clearedInvoice'],
        ];
    }


    /**
     * report the invoice to zatca.
     *
     * @param  string $route
     * @param  string $document_type
     * @return array
     */
    public function reportByShell(string $route, string $document_type): array
    {

        $scriptPath = base_path("modules/Zatca/SDK/zatca_sign.sh");
        $xml_invoice = $this->calculate($document_type);
        $cert = $this->seller->certificate;
        $cert = base64_decode($cert);
        $key = $this->seller->private_key;
        $key = base64_decode($key);
        $key = convertEcPrivateKeyToBase64($key);
        $invoiceHash = $this->invoice->previous_hash;


        if(!file_exists($scriptPath)){
            throw new ZatcaResponseException("The script file not found");
        }

        if(empty($cert) || empty($key)){
            throw new ZatcaResponseException("The certificate or private key is empty");
        }

        $xml_signed = signInvoiceWithBash($scriptPath,base64_decode($xml_invoice["clearedInvoice"]) ?? '', $cert, $key,$invoiceHash);

        $output = json_decode($xml_signed, true);

        if (isset($output['uuid']) && !empty($output['uuid'])) {

            $USERPWD = $this->seller->certificate . ':' . $this->seller->secret;

            $response = (new PostRequestAction)->handle(
                $route,
                [
                    'invoiceHash' => $output['invoiceHash'], # hashed invoice in base64 format
                    'uuid' => $output['uuid'],
                    'invoice' => $output['invoice'], # signed invoice in base64 format
                ],
                [
                    'Content-Type: application/json',
                    'Accept-Language: en',
                    'Accept-Version: V2',
                    'Clearance-Status: 1'
                ],
                $USERPWD
            );

            $output['clearedInvoice'] = $output['invoice'];

            \Log::info('Invoice signed and reported successfully', ["response" => $response, "output" => $output]);


        } else {

            \Log::error('Error in signing the invoice', [$output]);

            throw new ZatcaResponseException('Error in signing the invoice', $output);
        }
         return array_merge($response, $output);

    }
}
