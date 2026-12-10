<?php

namespace Modules\Zatca\Traits;

use DOMXPath;
use Exception;
use DOMDocument;
use phpseclib3\File\X509;
use Modules\Zatca\Helpers\InvoiceHelper;
use Modules\Zatca\Transformers\PriceFormat;
use Modules\Zatca\Services\Invoice\TLVProtocolService;

trait Zatca
{
    /**
     * The DN rerun from certificate not formatted as well , so reformat it
     * @return string
     */
    public function getFormattedIssuerDN($x509): string
    {
        $dnArray = explode(
            ",",
            str_replace(
                ["0.9.2342.19200300.100.1.25", "/", ", "],
                ["DC", ",", ","],
                $x509->getIssuerDN(X509::DN_STRING)
            )
        );

        return implode(", ", array_reverse($dnArray));
    }

    /**
     * get QR code data for stage 2 of zatca.
     *
     * @return string
     */
    protected function getQRCodeData(): string
    {

        $data = [
            $this->seller->registration_name,
            $this->seller->tax_number,
            (new InvoiceHelper)->getTimestamp($this->invoice),
            (new PriceFormat)->transform($this->invoice->total),
            (new PriceFormat)->transform($this->invoice->tax),
            $this->invoiceHash,
            $this->digitalSignature,
            $this->publicKey,
            (new InvoiceHelper)->getCertificateSignature($this->certificateOutput),
        ];

        $tlvEncoded = (new TLVProtocolService($data))->toBase64Format();

        return $tlvEncoded;
    }

    /**
     * get the digital signature in base64 format.
     *
     * @return string
     */
    protected function getDigitalSignature(): string
    {

        $hashBytes = base64_decode($this->invoiceHash);

        $privateKeyContent = base64_decode($this->seller->private_key);

        if (strpos($privateKeyContent, '-----BEGIN') === false) {
            $privateKeyContent = "-----BEGIN PRIVATE KEY-----\n" . chunk_split($privateKeyContent, 64, "\n") . "-----END PRIVATE KEY-----\n";
        }


        $privateKey = openssl_pkey_get_private($privateKeyContent);

        if ($privateKey === false) {
            throw new Exception("Failed to read private key. OpenSSL error: " . openssl_error_string());
        }

        $signature = '';

        if (!openssl_sign($hashBytes, $signature, $privateKey, OPENSSL_ALGO_SHA256)) {
            throw new Exception("Failed to sign the data.");
        }

        return base64_encode($signature);
    }


    public function getSignedPropertiesXML($xmlContent)
    {
        $dom = new DOMDocument();
        $dom->preserveWhiteSpace = true;
        $dom->loadXML($xmlContent);

        // Register XPath to handle namespaces
        $xpath = new DOMXPath($dom);
        $xpath->registerNamespace("xades", "http://uri.etsi.org/01903/v1.3.2#");

        // Find the xades:SignedProperties node
        $signedPropertiesNode = $xpath->query("//xades:SignedProperties")->item(0);

        if ($signedPropertiesNode) {
            $canonicalXml = $signedPropertiesNode->C14N();
            $canonicalXml = str_replace(' />', '/>', $canonicalXml);
            $canonicalXml = str_replace('></ds:DigestMethod>', '/>', $canonicalXml);

            $canonicalXml = str_replace('xmlns:xades="http://uri.etsi.org/01903/v1.3.2#"', '', $canonicalXml);
            $canonicalXml = str_replace('xmlns:ds="http://www.w3.org/2000/09/xmldsig#"', '', $canonicalXml);
            $canonicalXml = str_replace('xmlns="urn:oasis:names:specification:ubl:schema:xsd:Invoice-2" xmlns:cac="urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2" xmlns:cbc="urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2"  xmlns:ext="urn:oasis:names:specification:ubl:schema:xsd:CommonExtensionComponents-2" xmlns:sac="urn:oasis:names:specification:ubl:schema:xsd:SignatureAggregateComponents-2" xmlns:sbc="urn:oasis:names:specification:ubl:schema:xsd:SignatureBasicComponents-2" xmlns:sig="urn:oasis:names:specification:ubl:schema:xsd:CommonSignatureComponents-2"', '', $canonicalXml);
            $canonicalXml = str_replace(' >', '>', $canonicalXml);
            $canonicalXml = str_replace('  Algorithm', ' Algorithm', $canonicalXml);
            $canonicalXml = str_replace('  Id="xadesSignedProperties"', ' Id="xadesSignedProperties"', $canonicalXml);
            $canonicalXml = str_replace('  Id="xadesSignedProperties"', ' Id="xadesSignedProperties"', $canonicalXml);


            // Add 32 spaces before the first line of XML
            $lines = explode("\n", $canonicalXml);
            if (!empty($lines[0])) {
                $lines[0] = str_repeat(' ', 32) . $lines[0];
            }

            return implode("\n", $lines);
        }

        return null;
    }


    /**
     * get the tax subtotal items xml content.
     *
     * @return array
     */
    protected function getTaxSubtotalXmlContent(): array
    {
        $taxSubtotalXml = '';
        $itemsSubTotal = 0;
        $taxs = 0;
        foreach ($this->invoiceItems as $item) {

            $itemSubTotal = (new InvoiceHelper)->calculateSubTotal($item);
            $itemsSubTotal += $itemSubTotal;
            $taxs += $item->tax;
        }

        return [
            "itemsSubTotal" => $itemsSubTotal,
            "taxs" => $taxs,
        ];
    }

     /**
     * get the tax total xml content.
     *
     * @return array
     */
    protected function getTaxTotalXmlContent(): array
    {

        $totalTax = (new PriceFormat)->transform($this->invoice->tax);
        $sub_total = $this->getTaxSubtotalXmlContent();

        return [
            "totalTax" => $totalTax,
            "sub_total" => $sub_total['itemsSubTotal'] ?? 0,
            "taxs" => $sub_total['taxs'] ?? 0,
        ];
    }

    /**
     * set previous invoice hash xml data.
     *
     * @return string
     */
    protected function setPreviousInvoiceHash(): string
    {
        $previousHash = $this->invoice->previous_hash;


        if (empty($previousHash)) {

            $previousHash = "NWZlY2ViNjZmZmM4NmYzOGQ5NTI3ODZjNmQ2OTZjNzljMmRiYzIzOWRkNGU5MWI0NjcyOWQ3M2EyN2ZiNTdlOQ=="; // Default value for first invoice
        }

        return $previousHash;
    }
}
