<?php

namespace Modules\Zatca\Helpers;

use DOMXPath;
use Exception;
use DOMDocument;
use Carbon\Carbon;
use phpseclib3\File\X509;
use Illuminate\Support\Facades\View;
use Modules\Zatca\Classes\InvoiceType;
use Modules\Zatca\Classes\DocumentType;
use Modules\Zatca\Exceptions\ZatcaResponseException;
use Modules\Zatca\Helpers\InvoiceHelper;
use Modules\Zatca\Transformers\PublicKey;
use Modules\Zatca\Transformers\PriceFormat;
use Modules\Zatca\Services\Invoice\TLVProtocolService;
use Modules\Zatca\Traits\Zatca;

class ZatcaHelper
{
    use Zatca;

    protected $seller;
    protected $invoice;
    protected $client;
    protected $invoiceItems;
    protected $certificateOutput;
    protected $issuerName;
    protected $digitalSignature;
    protected $publicKey;
    protected $invoiceHash;
    protected $documentType;

    public function __construct(object $seller, object $invoice, ?object $client)
    {
        $this->seller = $seller;
        $this->invoice = $invoice;
        $this->client = $client;
        $this->invoiceItems = array_values($invoice->invoice_items);
    }

    /**
     * Generate Simplified Invoice XML
     *
     * @param string $document_type
     * @param bool $isHash
     * @return string
     */
    public function generateInvoiceXml(string $document_type, bool $isHash = false): string
    {
        $this->documentType = $document_type;

        $template = $this->getXmlTemplate($document_type);

        \Log::info("Document Type: form GenerateInvoiceXml " . $document_type);

        if (!$template) {
            throw new ZatcaResponseException("Invalid document type provided.");
        }

        $xmlString = $this->renderXmlTemplate($template, $isHash);

        $replacements = $this->getReplacementData();

        return str_replace(array_keys($replacements), array_values($replacements), $xmlString);
    }

    /**
     * Render the XML template with appropriate data
     *
     * @param string $template
     * @param bool $isHash
     * @return string
     */
    private function renderXmlTemplate(string $template, bool $isHash): string
    {
        return View::make($template, [
            'is_hashed_invoice' => $isHash,
            'invoiceItems' => $this->invoiceItems,
            'is_credit_or_debit_note' => ($this->isCreditNote($this->documentType) || $this->isDebitNote($this->documentType)),
            'is_standard_invoice' => $this->isStandardInvoice($this->documentType),
        ])->render();
    }

    /**
     * Generate replacements for XML placeholders
     *
     * @return array
     */
    private function getReplacementData(): array
    {
        $taxDetails = $this->getTaxTotalXmlContent();

        return [
            "SET_INVOICE_SERIAL_NUMBER" => $this->invoice->invoice_number,
            "SET_TERMINAL_UUID" => $this->invoice->invoice_uuid,
            "SET_ISSUE_DATE" => $this->invoice->invoice_date,
            "SET_ISSUE_TIME" => $this->invoice->invoice_time,
            "SET_DOCUMENT" => $this->documentType,
            "SET_INVOICE_TYPE" => $this->invoice->invoice_type,
            "SET_CURRENCY" => $this->invoice->currency,
            "SET_INVOICE_COUNTER_NUMBER" => $this->invoice->id,
            "SET_PREVIOUS_INVOICE_HASH" => $this->setPreviousInvoiceHash(),
            "SET_INVOICE_PAYMENT_TYPE" => $this->invoice->payment_type,
            "SET_INVOICE_NUMBER" => $this->invoice->invoice_billing_id,
            "SET_BILLING_DATE" => $this->invoice->billing_invoice_date_time,
            "SET_INVOICE_NOTE" => $this->invoice->invoice_note ?? "order return for invoice number " . $this->invoice->invoice_number,
            "SET_ACTUALDELIVERY_DATE" => Carbon::parse($this->invoice->invoice_date)->format("Y-m-d"),
            "SET_LATESTDELIVERY_DATE" => Carbon::parse($this->invoice->invoice_due_date)->format("Y-m-d"),
            "SET_COMMERCIAL_REGISTRATION_NUMBER" => setting('company.cr_number'),
            "SET_STREET_NAME" => $this->seller->street_name,
            "SET_BUILDING_NUMBER" => $this->seller->building_number,
            "SET_PLOT_IDENTIFICATION" => $this->seller->plot_identification,
            "SET_CITY_SUBDIVISION" => $this->seller->city_sub_division,
            "SET_CITY" => $this->seller->city,
            "SET_POSTAL_NUMBER" => $this->seller->postal_number,
            "SET_SUPPLIER_COUNTRY" => $this->seller->country,
            "SET_VAT_NUMBER" => $this->seller->tax_number,
            "SET_VAT_NAME" => $this->seller->registration_name,
            "SET_CLIENT_VAT_NUMBER" => $this->client->tax_number,
            "SET_CLIENT_STREET_NAME" => $this->client->street_name,
            "SET_CLIENT_BUILDING_NUMBER" => $this->client->building_number,
            "SET_CLIENT_SUB_DIVISION_NAME" => $this->client->city_subdivision_name,
            "SET_CLIENT_CITY_NAME" => $this->client->city,
            "SET_CLIENT_COUNTRY_NAME" => $this->client->country,
            "SET_CLIENT_POSTAL_ZONE" => $this->client->postal_number,
            "SET_CLIENT_REGISTRATION_NAME" => $this->client->registration_name,
            "TOTAL_TAX_AMOUNT" => (new PriceFormat)->transform($this->invoice->total),
            "SET_TAX_AMOUNT" => $taxDetails['totalTax'] ?? 0,
            "ITEM_SUB_TOTAL" => $taxDetails['sub_total'] ?? 0,
            "ITEM_TOTAL_TAX" => $taxDetails['taxs'] ?? 0,
            "SET_TAX_VALUE" => (new PriceFormat)->transform(15),
            "SET_LINE_EXTENSION_AMOUNT" => (new PriceFormat)->transform($this->invoice->total - $this->invoice->tax),
            "SET_NET_TOTAL" => (new PriceFormat)->transform($this->invoice->total),
        ];
    }

    /**
     * Generate the invoice hash
     *
     * @param string $xmlContent
     * @return string
     */
    public function getHashInvoice(string $xmlContent): string
    {
        $doc = new DOMDocument();
        $doc->preserveWhiteSpace = true;
        $doc->loadXML($xmlContent);

        $xpath = new DOMXPath($doc);
        $xpath->registerNamespace('cbc', 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2');
        $xpath->registerNamespace('cac', 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2');
        $xpath->registerNamespace('ext', 'urn:oasis:names:specification:ubl:schema:xsd:CommonExtensionComponents-2');

        $this->removeUnwantedNodes($xpath);

        $inv = $doc->C14N(false, false);
        file_put_contents(storage_path('logs/hash_.xml'), $inv);

        return base64_encode(hash('sha256', $inv, true));
    }

    /**
     * Remove unwanted XML nodes
     *
     * @param DOMXPath $xpath
     */
    private function removeUnwantedNodes(DOMXPath $xpath): void
    {
        $ublextensions = $xpath->query('//ext:UBLExtensions');
        foreach ($ublextensions as $node) {
            $node->parentNode->removeChild($node);
        }

        $qrCodeReference = $xpath->query('//cac:AdditionalDocumentReference[cbc:ID="QR"]');
        foreach ($qrCodeReference as $node) {
            $node->parentNode->removeChild($node);
        }

        $signature = $xpath->query('//cac:Signature');
        foreach ($signature as $node) {
            $node->parentNode->removeChild($node);
        }
    }

    // Other methods remain the same...

    public function getSignedInvoice($document_type): array
    {
        $xmlContent = $this->generateInvoiceXml($document_type, true);

        $getHasInvoice = $this->getHashInvoice($xmlContent);
        $this->invoiceHash = $getHasInvoice;

        $file = storage_path('logs/invoice_hash.xml');
        file_put_contents($file, $getHasInvoice);

        $this->digitalSignature = $this->getDigitalSignature();

        $csrX509 = "-----BEGIN CERTIFICATE-----\r\n" . base64_decode($this->seller->certificate) . "\r\n-----END CERTIFICATE-----";

        $x509 = new X509();

        $this->certificateOutput = $x509->loadX509($csrX509);

        $this->publicKey         = (new PublicKey)->transform($x509->getPublicKey());


        $issuerSerialNumber = $this->certificateOutput['tbsCertificate']['serialNumber']->toString();


        $this->issuerName        = $this->getFormattedIssuerDN($x509);


        $replaceData = [
            "SET_INVOICE_HASH" => $getHasInvoice,
            "SET_DIGITAL_SIGNATURE" => $this->digitalSignature,
            "SET_CERTIFICATE_VALUE" => base64_decode($this->seller->certificate),
            "SET_SIGN_TIMESTAMP" => (new InvoiceHelper)->getSigningTime($this->invoice),
            "SET_CERTIFICATE_HASH" => (new InvoiceHelper)->getHashedCertificate($this->seller->certificate),
            "SET_CERTIFICATE_SERIAL_NUMBER" => $issuerSerialNumber,
            "SET_CERTIFICATE_ISSUER" => $this->issuerName,
        ];

        $xmlContent = str_replace(array_keys($replaceData), array_values($replaceData), $xmlContent);

        $getSignedProperties = $this->getSignedPropertiesXML($xmlContent);

        $replaceData["SET_SIGNED_PROPERTIES_HASH"] = (new InvoiceHelper)->getHashSignedProperity($getSignedProperties);

        $replaceData["SET_QR_CODE_DATA"] = $this->getQRCodeData();

        $xmlContent = str_replace(array_keys($replaceData), array_values($replaceData), $xmlContent);

        $dom = new DOMDocument();
        $dom->preserveWhiteSpace = true;
        $dom->loadXML($xmlContent);


        $xmlContent = $dom->saveXML();


        $xmlContent = str_replace('</Invoice>
', '</Invoice>', $xmlContent);

        $file = storage_path('logs/signed_invoice.xml');
        file_put_contents($file, $xmlContent);



        return [
            'invoiceHash' => $getHasInvoice,
            'clearedInvoice' => base64_encode($xmlContent),
        ];
    }


    private function isStandardInvoice($document_type)
    {
        return $document_type === DocumentType::STANDARD || strpos($document_type, '01') === 0;
    }


    private function isSimplifiedInvoice($document_type)
    {
        return $document_type === DocumentType::SIMPILIFIED || strpos($document_type, '02') === 0;
    }

    private function isCreditNote()
    {
        return in_array($this->invoice->invoice_type, [InvoiceType::CREDIT_NOTE]);
    }

    private function isDebitNote()
    {
        return in_array($this->invoice->invoice_type, [InvoiceType::REFUND_INVOICE]);
    }

    private function getXmlTemplate($document_type)
    {
        // Determine the base template based on the document type
        $template = $this->getBaseTemplate($document_type);

        // Return the final template based on the invoice type
        if ($this->isCreditNote()) {
            return "{$template}.credit_note";
        }

        if ($this->isDebitNote()) {
            return "{$template}.sales-debit-note";
        }

        return "{$template}.invoice"; // Default case
    }

    private function getBaseTemplate($document_type)
    {
        \Log::info("Document Type: form GetBaseTemplate " . $document_type);
        if ($this->isStandardInvoice($document_type)) {
            return 'zatca::template.standard';
        }

        if ($this->isSimplifiedInvoice($document_type)) {
            return 'zatca::template.simplified';
        }

        throw new ZatcaResponseException("Invalid document type provided.");
    }
}
