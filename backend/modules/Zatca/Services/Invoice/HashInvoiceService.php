<?php

namespace Modules\Zatca\Services\Invoice;

use DOMDocument;
use Modules\Zatca\Classes\InvoiceType;
use Modules\Zatca\Actions\GetXmlFileAction;

class HashInvoiceService
{
    /**
     * the document type.
     *
     * @var string
     */
    protected $documentType;

    /**
     * the xml invoice content.
     *
     * @var string
     */
    protected $invoiceXml;

    protected $invoiceFullXml;  // New variable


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
     * @var object|null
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
    public function __construct(object $seller, object $invoice, ?object $client)
    {
        $this->seller   = $seller;

        $this->invoice  = $invoice;

        $this->client   = $client;
    }

    /**
     * generate the hash invoice.
     *
     * @param  string $document_type
     * @return string
     */
    public function generate(string $document_type): string
    {
        $this->documentType = $document_type;

        // Load the XML file
        $this->invoiceXml = (new GetXmlFileAction)->handle('xml_to_hash');

        // Eliminate unnecessary characters like carriage returns
        $this->invoiceXml = str_replace("\r", "", $this->invoiceXml);

        $this->invoiceFullXml = $this->invoiceXml;  // Assign the initial value to $invoiceFullXml



        $this->invoiceXml = str_replace(
            ['SET_XML_ENCODING', 'SET_UBL_EXTENSIONS_FOR_SIGNED', 'SET_QR_AND_SIGNATURE_FOR_SIGNED'],
            '',
            $this->invoiceXml
        );


        // Generate XML content
        $this->xmlGenerator();

        $this->xmlGeneratorFullXml();  // Generate full XML content

        // Load XML into DOMDocument
        $canonicalXml = $this->invoiceXml;  // Use $invoiceFullXml instead of $invoiceXml
        //save the canonicalized XML in storage
        $file = storage_path('logs/canonicalized_invoice.xml');
        file_put_contents($file, $canonicalXml);

        // Generate SHA-256 hash and return as base64
        $invoiceHash = hash('sha256', $canonicalXml, true);

        return base64_encode(($invoiceHash));
    }

    protected function xmlGeneratorFullXml(): void
    {
        $this->setInvoiceDetails();
        $this->setInvoiceBillingReferenceIfExists();
        $this->setPreviousInvoiceHash();
        $this->setAccountingSupplierParty();
        $this->setAccountingCustomerParty();
        $this->setDeliveryDate();
        $this->setInvoicePaymentMeans();

        (new XmlInvoiceItemsService($this->invoice))->generate($this->invoiceFullXml);  // Use $invoiceFullXml instead of $invoiceXml

        // Replace necessary placeholders in $invoiceFullXml
        $this->invoiceFullXml = str_replace('SET_CURRENCY', $this->invoice->currency, $this->invoiceFullXml);
    }

    /**
     * get the invoice xml content.
     *
     * @return string
     */
    public function getInvoiceXmlContent(): string
    {
        return $this->invoiceXml;
    }

    /**
     * get the invoice xml content.
     *
     * @return string
     */
    public function getInvoiceFullXmlContent(): string
    {
       return $this->invoiceFullXml;
    }

    /**
     * generate xml of hashed invoice.
     *
     * @return void
     */
    protected function xmlGenerator(): void
    {
        $this->setInvoiceDetails();

        $this->setInvoiceBillingReferenceIfExists();

        $this->setPreviousInvoiceHash();

        $this->setAccountingSupplierParty();

        $this->setAccountingCustomerParty();

        $this->setDeliveryDate();

        $this->setInvoicePaymentMeans();

        (new XmlInvoiceItemsService($this->invoice))->generate($this->invoiceXml);

        $this->invoiceXml = str_replace('SET_CURRENCY', $this->invoice->currency, $this->invoiceXml);
    }

    /**
     * assign xml data to the invoice content.
     *
     * @param  string $tag
     * @param  mixed $value
     * @return void
     */
    protected function setXmlInvoiceItem(string $tag, $value): void
    {
        if (empty($value)) {
            // Remove the entire line containing the tag
            $this->invoiceXml = preg_replace('/^\s*' . preg_quote($tag, '/') . '\s*\n?/m', '', $this->invoiceXml);
            $this->invoiceFullXml = preg_replace('/^\s*' . preg_quote($tag, '/') . '\s*\n?/m', '', $this->invoiceFullXml);
        } else {
            // Replace the tag with the actual value
            $this->invoiceXml = str_replace($tag, $value, $this->invoiceXml);
            $this->invoiceFullXml = str_replace($tag, $value, $this->invoiceFullXml);
        }
    }


    /**
     * set invoice details xml data.
     * @return void
     */
    protected function setInvoiceDetails(): void
    {
        $this->setXmlInvoiceItem('SET_INVOICE_SERIAL_NUMBER', $this->invoice->invoice_number);
        $this->setXmlInvoiceItem('SET_TERMINAL_UUID', $this->invoice->invoice_uuid);
        $this->setXmlInvoiceItem('SET_ISSUE_DATE', $this->invoice->invoice_date);
        $this->setXmlInvoiceItem('SET_ISSUE_TIME', $this->invoice->invoice_time);
        $this->setXmlInvoiceItem('SET_INVOICE_TYPE', $this->invoice->invoice_type);
        $this->setXmlInvoiceItem('SET_DOCUMENT', $this->documentType);
        $this->setXmlInvoiceItem('SET_INVOICE_COUNTER_NUMBER', $this->invoice->id);
    }

    /**
     * set invoice billing reference xml data.
     *
     * @return void
     */
    protected function setInvoiceBillingReferenceIfExists(): void
    {
        $billingReferenceContent = '';

        $billingDate = $this->invoice->billing_invoice_date_time ?? null;

        $billingId = $this->invoice->invoice_billing_id ?? null;


        if ($billingId) {

            $billingReferenceContent = (new GetXmlFileAction)->handle('xml_billing_reference');

            $billingReferenceContent = str_replace([
                "SET_INVOICE_NUMBER",
                "SET_BILLING_DATE",
            ], [
                $billingId,
                $billingDate,
            ], $billingReferenceContent);

            $this->setXmlInvoiceItem('SET_BILLING_REFERENCE', $billingReferenceContent);
        }

        $this->setXmlInvoiceItem('SET_BILLING_REFERENCE', $billingReferenceContent);
    }

    /**
     * set previous invoice hash xml data.
     *
     * @return void
     */
    protected function setPreviousInvoiceHash(): void
    {
        $previousHash = $this->invoice->previous_hash;

        if (! $previousHash) {

            $previousHash = base64_encode(hash('sha256', 0, true));
        }

        $this->setXmlInvoiceItem('SET_PREVIOUS_INVOICE_HASH', $previousHash);
    }

    /**
     * set accounting supplier party xml data.
     *
     * @return void
     */
    protected function setAccountingSupplierParty(): void
    {
        $this->setXmlInvoiceItem('SET_COMMERCIAL_REGISTRATION_NUMBER', $this->seller->registration_number);
        $this->setXmlInvoiceItem('SET_STREET_NAME', $this->seller->street_name);
        $this->setXmlInvoiceItem('SET_BUILDING_NUMBER', $this->seller->building_number);
        $this->setXmlInvoiceItem('SET_PLOT_IDENTIFICATION', $this->seller->plot_identification);
        $this->setXmlInvoiceItem('SET_CITY_SUBDIVISION', $this->seller->city_sub_division);
        $this->setXmlInvoiceItem('SET_CITY', $this->seller->city);
        $this->setXmlInvoiceItem('SET_POSTAL_NUMBER', $this->seller->postal_number);
        $this->setXmlInvoiceItem('SET_SUPPLIER_COUNTRY', $this->seller->country);
        $this->setXmlInvoiceItem('SET_VAT_NUMBER', $this->seller->tax_number);
        $this->setXmlInvoiceItem('SET_VAT_NAME', $this->seller->registration_name);
    }

    /**
     * set accounting customer party xml data.
     *
     * @return void
     */
    protected function setAccountingCustomerParty(): void
    {
        $clientContent = '';

        if ($this->client) {

            $clientContent = (new GetXmlFileAction)->handle('xml_customer');

            $clientContent = str_replace('SET_CLIENT_VAT_NUMBER', $this->client->tax_number, $clientContent);
            $clientContent = str_replace('SET_CLIENT_STREET_NAME', $this->client->street_name, $clientContent);
            $clientContent = str_replace('SET_CLIENT_BUILDING_NUMBER', $this->client->building_number, $clientContent);
            $clientContent = str_replace('SET_CLIENT_PLOT_IDENTIFICATION', $this->client->plot_identification, $clientContent);
            $clientContent = str_replace('SET_CLIENT_SUB_DIVISION_NAME', $this->client->city_subdivision_name, $clientContent);
            $clientContent = str_replace('SET_CLIENT_CITY_NAME', $this->client->city, $clientContent);
            $clientContent = str_replace('SET_CLIENT_COUNTRY_NAME', $this->client->country, $clientContent);
            $clientContent = str_replace('SET_CLIENT_POSTAL_ZONE', $this->client->postal_number, $clientContent);
            $clientContent = str_replace('SET_CLIENT_REGISTRATION_NAME', $this->client->registration_name, $clientContent);
        }

        $this->setXmlInvoiceItem('SET_CLIENT', $clientContent);

        // echo $clientContent; die;
    }

    /**
     * set invoice payment type.
     * set invoice note.
     * set payment note.
     *
     * @return void
     */
    protected function setInvoicePaymentMeans(): void
    {
        $paymentTypeContent = (new GetXmlFileAction)->handle('xml_payment_means');

        $paymentTypeContent = str_replace('SET_INVOICE_PAYMENT_TYPE', $this->invoice->payment_type, $paymentTypeContent);

        $invoiceNoteContent = '';

        $invoiceType = (int) $this->invoice->invoice_type;

        if (in_array($invoiceType, [InvoiceType::REFUND_INVOICE, InvoiceType::CREDIT_NOTE])) {

            $invoiceNoteContent = (new GetXmlFileAction)->handle('xml_invoice_note');

            $reason = $this->invoice->invoice_note ?? $this->getDefaultReason($invoiceType);

            $invoiceNoteContent = str_replace('SET_INVOICE_NOTE', $reason, $invoiceNoteContent);
        }

        $paymentNoteContent = '';

        if ($this->invoice->payment_note) {

            $paymentNoteContent = (new GetXmlFileAction)->handle('xml_payment_note');

            $paymentNoteContent = str_replace('SET_PAYMENT_NOTE', $this->invoice->payment_note, $paymentNoteContent);
        }

        $paymentTypeContent = str_replace('SET_INVOICE_NOTE', $invoiceNoteContent, $paymentTypeContent);

        $paymentTypeContent = str_replace('SET_PAYMENT_NOTE', $paymentNoteContent, $paymentTypeContent);

        $this->setXmlInvoiceItem('SET_PAYMENT_TYPE', $paymentTypeContent);
    }

    /**
     * get default reason of [refund|credit]
     *
     * @param  int $invoiceType
     * @return string
     */
    protected function getDefaultReason(int $invoiceType): string
    {
        if ($invoiceType === InvoiceType::REFUND_INVOICE) {
            return 'Refund Items';
        } else if ($invoiceType === InvoiceType::CREDIT_NOTE) {
            return 'Credit Invoice';
        } else return '';
    }


    protected function setDeliveryDate(): void
    {
        $this->setXmlInvoiceItem('SET_DELIVERY_DATE', $this->invoice->invoice_date);
    }
}
