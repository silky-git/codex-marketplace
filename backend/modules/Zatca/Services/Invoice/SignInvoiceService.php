<?php

namespace Modules\Zatca\Services\Invoice;

use DOMXPath;
use DOMDocument;
use phpseclib3\File\X509;
use Modules\Zatca\Helpers\InvoiceHelper;
use Modules\Zatca\Transformers\PublicKey;
use Modules\Zatca\Actions\GetXmlFileAction;
use Modules\Zatca\Transformers\PriceFormat;
use Exception;

class SignInvoiceService
{
    /**
     * the digital signature for zatca in base64 format.
     *
     * @var string
     */
    protected $digitalSignature;

    /**
     * the certificate output.
     *
     * @var array
     */
    protected $certificateOutput;

    /**
     * the issuer name.
     *
     * @var string
     */
    protected $issuerName;

    /**
     * the public key.
     *
     * @var string
     */
    protected $publicKey;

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
     * the invoice xml content.
     *
     * @var string
     */
    protected $invoiceXml;

    /**
     * the hashed invoice in base64 format.
     *
     * @var string
     */
    protected $invoiceHash;

    /**
     * __construct
     *
     * @param  object $seller
     * @param  string $invoice_hash
     * @return void
     */
    public function __construct(object $seller, object $invoice, string $invoice_xml, string $invoice_hash)
    {
        $this->seller       = $seller;

        $this->invoice      = $invoice;

        $this->invoiceXml   = $invoice_xml;

        $this->invoiceHash  = $invoice_hash;
    }

    /**
     * generate the signed invoice in base64 format.
     *
     * @return string
     */
    public function generate(): string
    {
        $this->setUp();



        $this->invoiceXml = str_replace('SET_XML_ENCODING', '<?xml version="1.0" encoding="UTF-8"?>', $this->invoiceXml);

        $this->invoiceXml = str_replace(
            'SET_UBL_EXTENSIONS_FOR_SIGNED',
            $this->getUBLExtensions(),
            $this->invoiceXml
        );

        $this->invoiceXml = str_replace(
            'SET_QR_AND_SIGNATURE_FOR_SIGNED',
            $this->getQRCodeData(),
            $this->invoiceXml
        );

        // save the signed invoice in storage
        $file = storage_path('logs/signed_invoice.xml');
        file_put_contents($file, $this->invoiceXml);


        return base64_encode($this->invoiceXml);
    }

    /**
     * setUp data used in this service.
     *
     * @return void
     */
    protected function setUp(): void
    {
        $csrX509 = "-----BEGIN CERTIFICATE-----\r\n" . base64_decode($this->seller->certificate) . "\r\n-----END CERTIFICATE-----";

        $x509 = new X509();

        $this->certificateOutput = $x509->loadX509($csrX509);


        $this->issuerName        = $this->getFormattedIssuerDN($x509);
        // die($this->issuerName);

        $this->publicKey         = (new PublicKey)->transform($x509->getPublicKey());

        $this->digitalSignature = $this->getDigitalSignature();

        // dd($this->certificateOutput, $this->issuerName, $this->publicKey, $this->digitalSignature);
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

    /**
     * get the UBL extensions xml content.
     *
     * @return string
     */
    protected function getUBLExtensions(): string
    {
        $xml = (new GetXmlFileAction)->handle('xml_ubl_extensions');

        $xml = str_replace('SET_INVOICE_HASH', $this->invoiceHash, $xml);

        list($signedProperties, $signedPropertiesHash) = $this->getSignedProperties();

        $xml = str_replace('SET_SIGNED_PROPERTIES_HASH', $signedPropertiesHash, $xml);

        $xml = str_replace('SET_DIGITAL_SIGNATURE', $this->digitalSignature, $xml);

        $xml = str_replace('SET_CERTIFICATE_VALUE', base64_decode($this->seller->certificate), $xml);

        $xml = str_replace('SET_CERTIFICATE_SIGNED_PROPERTIES', $signedProperties, $xml);


        return $xml;
    }

    /**
     * get the signed properties.
     *
     * @return array
     */
    protected function getSignedProperties(): array
    {
        $signaturePart = '<xades:SignedProperties xmlns:xades="http://uri.etsi.org/01903/v1.3.2#" Id="xadesSignedProperties">' . PHP_EOL .
            '                                <xades:SignedSignatureProperties>' . PHP_EOL .
            '                                    <xades:SigningTime>SIGNING_TIME_VALUE</xades:SigningTime>' . PHP_EOL .
            '                                    <xades:SigningCertificate>' . PHP_EOL .
            '                                        <xades:Cert>' . PHP_EOL .
            '                                            <xades:CertDigest>' . PHP_EOL .
            '                                                <ds:DigestMethod xmlns:ds="http://www.w3.org/2000/09/xmldsig#" Algorithm="http://www.w3.org/2001/04/xmlenc#sha256"/>' . PHP_EOL .
            '                                                <ds:DigestValue xmlns:ds="http://www.w3.org/2000/09/xmldsig#">HASH_DIGEST_VALUE</ds:DigestValue>' . PHP_EOL .
            '                                            </xades:CertDigest>' . PHP_EOL .
            '                                            <xades:IssuerSerial>' . PHP_EOL .
            '                                                <ds:X509IssuerName xmlns:ds="http://www.w3.org/2000/09/xmldsig#">ISSUER_NAME</ds:X509IssuerName>' . PHP_EOL .
            '                                                <ds:X509SerialNumber xmlns:ds="http://www.w3.org/2000/09/xmldsig#">SERIAL_NUMBER</ds:X509SerialNumber>' . PHP_EOL .
            '                                            </xades:IssuerSerial>' . PHP_EOL .
            '                                        </xades:Cert>' . PHP_EOL .
            '                                    </xades:SigningCertificate>' . PHP_EOL .
            '                                </xades:SignedSignatureProperties>' . PHP_EOL .
            '                            </xades:SignedProperties>';

        $issuerSerialNumber = $this->certificateOutput['tbsCertificate']['serialNumber']->toString();

        $signaturePart = str_replace("\r\n", "\n", $signaturePart);
        $signaturePart = trim($signaturePart);

        $signaturePart =   str_replace([
            'SIGNING_TIME_VALUE',
            'HASH_DIGEST_VALUE',
            'ISSUER_NAME',
            'SERIAL_NUMBER',

        ], [
            (new InvoiceHelper)->getSigningTime($this->invoice),
            (new InvoiceHelper)->getHashedCertificate($this->seller->certificate),
            $this->issuerName,
            $issuerSerialNumber,
        ], $signaturePart);

        $xmlDoc = new DOMDocument("1.0", "utf-8");
        $xmlDoc->loadXML($signaturePart);
        $xmlDoc->preserveWhiteSpace = true; // Keep original spaces and tabs
        $xmlDoc->formatOutput = false; // Prevent auto-formatting

        // Use XPath to extract the <xades:SignedProperties> node
        $xpath = new DOMXPath($xmlDoc);
        $xpath->registerNamespace("xades", "http://uri.etsi.org/01903/v1.3.2#"); // Register namespace
        $signedPropertiesNode = $xpath->query("//xades:SignedProperties")->item(0);

        if ($signedPropertiesNode) {
            $signedPropertiesXml = $xmlDoc->saveXML($signedPropertiesNode);
            $hashedSignedProperties = base64_encode(hash('sha256', $signedPropertiesXml, true));
            \Log::info("SignedProperties node found");
            \Log::info($signedPropertiesXml);
            \Log::info("Hashed SignedProperties: " ,[ $hashedSignedProperties]);
        } else {
            \Log::error("SignedProperties node not found");
        }


        return [

            $signedPropertiesXml,
            $hashedSignedProperties

            // (new InvoiceHelper)->getHashSignedProperity($hashedSignedProperties)
        ];
    }

    /**
     * get QR code data for stage 2 of zatca.
     *
     * @return string
     */
    protected function getQRCodeData(): string
    {
        $xml = (new GetXmlFileAction)->handle('xml_qr_and_signature');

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

        $xml = str_replace('SET_QR_CODE_DATA', $tlvEncoded, $xml);

        $xml = rtrim($xml, "\n");

        return $xml;
    }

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
}
