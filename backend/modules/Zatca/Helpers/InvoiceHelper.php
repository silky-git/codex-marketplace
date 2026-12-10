<?php

namespace Modules\Zatca\Helpers;

use Carbon\Carbon;
use DOMXPath;
use DOMDocument;
use Modules\Zatca\Objects\InvoiceItem;

class InvoiceHelper
{
    /**
     * calculate item sub total.
     *
     * @param  InvoiceItem $item
     * @return float
     */
    public function calculateSubTotal(InvoiceItem $item): float
    {
        return $item->total - $item->tax;
        // return ($item['price'] * $item['quantity']) - $item['discount'];
    }

    /**
     * get the signing time.
     *
     * @param  object $invoice
     * @return string
     */
    public function getSigningTime(object $invoice): string
    {
        return   $timePlus3 = Carbon::now('UTC')->addHours(3)->format('Y-m-d\TH:i:s');
        // TODO : must send the date of signing time when post simplified invoice.
        return "{$invoice->invoice_date}T{$invoice->invoice_time}";
    }

    /**
     * get the timestamp of invoice.
     *
     * @param  object $invoice
     * @return string
     */
    public function getTimestamp(object $invoice): string
    {
        return "{$invoice->invoice_date}T{$invoice->invoice_time}";
    }

    /**
     * get the hashed certificate in base64 format.
     * note : certificate parameter is in base64 format.
     *
     * @param  mixed $certificate
     * @return string
     */
    public function getHashedCertificate(string $certificate): string
    {
        $certificate = base64_decode($certificate);

        $certificate = hash('sha256', $certificate, false);

        return base64_encode($certificate);
    }

    /**
     * get hash signed properity in base64 format.
     *
     * @param  string $signed_properties
     * @return string
     */
    public function getHashSignedProperity(string $signed_properties): string
    {
        $hashBytes = hash('sha256', $signed_properties, true);

        $hashHex = bin2hex($hashBytes);

        return base64_encode($hashHex);
    }



    /**
     * get the certificate signature from certificate output.
     *
     * @param  mixed $certificate_output
     * @return string
     */
    public function getCertificateSignature(array $certificate_output): string
    {
        $signature = unpack('H*', $certificate_output['signature'])['1'];

        return pack('H*', substr($signature, 2));
    }

    /**
     * Extracts the QR code data from an XML string.
     *
     * This function searches the XML for the <cbc:ID>QR</cbc:ID> element,
     * then looks for the corresponding <cac:Attachment> and
     * <cbc:EmbeddedDocumentBinaryObject> elements to retrieve the QR code's data.
     *
     * @param string $xmlString The XML string to be parsed.
     * @return string The QR code data if found, or an error message if not.
     */
    public static function getQRCodeFromXML($xmlString)
    {

        $dom = new DOMDocument();
        $dom->loadXML($xmlString);

        // Create XPath object
        $xpath = new DOMXPath($dom);

        $rtn = "";

        // Register namespaces
        $xpath->registerNamespace('cbc', 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2');
        $xpath->registerNamespace('cac', 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2');

        // Find <cbc:ID>QR</cbc:ID>
        $idNodes = $xpath->query("//cbc:ID[text()='QR']");

        // If QR tag exists, extract the QR code
        if ($idNodes->length > 0) {
            $attachmentNode = $idNodes->item(0)->parentNode->getElementsByTagName("Attachment")->item(0);
            if ($attachmentNode) {
                $embeddedDocNode = $attachmentNode->getElementsByTagName("EmbeddedDocumentBinaryObject")->item(0);
                return $embeddedDocNode ? trim($embeddedDocNode->nodeValue) : null;
            }
        }

        return "";
    }

    public static function getUBLExtensionFromXml($invoice)
    {
        // Initialize DOMDocument and load the XML
        $dom = new DOMDocument();
        $dom->loadXML($invoice);

        // Create XPath object
        $xpath = new DOMXPath($dom);

        // Register namespaces if required (based on your XML)
        $xpath->registerNamespace('cbc', 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2'); // Example namespace for cbc
        $xpath->registerNamespace('ubl', 'urn:oasis:names:specification:ubl:schema:xsd:Invoice-2'); // Example namespace for ubl

        // Query for UBL Extension data
        $extensions = $xpath->query('//ext:UBLExtensions');

        // Check if extensions are found and return the first one as a string
        if ($extensions->length > 0) {
            $extensionContent = $dom->saveXML($extensions->item(0));
            return $extensionContent;
        }

        // Return an empty string if no UBL Extension is found
        return "";
    }


}
