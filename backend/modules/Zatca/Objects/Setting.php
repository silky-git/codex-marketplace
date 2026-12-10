<?php

namespace Modules\Zatca\Objects;

class Setting
{
    public $otp;

    public $emailAddress;

    public $commonName;

    public $organizationalUnitName;

    public $organizationName;

    public $taxNumber;

    public $registeredAddress;

    public $businessCategory;

    public $egsSerialNumber;

    /**
     * the invoice type
     * 0100 for Simplified Tax Invoice|Simplified Debit Note|Simplified Credit Note
     * 1000 for Standard Tax Invoice|Standard Debit Note|Standard Credit Note.
     * 1100 for all six sample invoices.
     *
     * @var mixed
     */
    public $invoiceType;

    /**
     * the country is default SA.
     *
     * @var string
     */
    public $countryName;

    public function __construct(
        string $otp,
        string $emailAddress,
        string $commonName,
        string $organizationalUnitName,
        string $organizationName,
        string $taxNumber,
        string $registeredAddress,
        string $businessCategory,
        string $egsSerialNumber = NULL,
        string $invoiceType = '1100',
        string $countryName = 'SA'
    ) {
        $this->otp                          = $otp;
        $this->emailAddress                 = $emailAddress;
        $this->commonName                   = $commonName;
        $this->organizationalUnitName       = $organizationalUnitName;
        $this->organizationName             = $organizationName;
        $this->taxNumber                    = $taxNumber;
        $this->registeredAddress            = $registeredAddress;
        $this->businessCategory             = $businessCategory;
        $this->egsSerialNumber              = $egsSerialNumber ??  $this->generateEgsSerialNumber();
        $this->invoiceType                  = $invoiceType;
        $this->countryName                  = $countryName;
    }

    /**
     * generate egs serial number.
     *
     * @return string
     */
    public function generateEgsSerialNumber(): string
    {
        // Predefined parts
        $predefined = ['SILKY', 'V2'];

        // Dynamically generate random text for the 3rd part
        $seed = str_split('ABCDEFGHIJKLMNOPQRSTUVWXYZ');
        shuffle($seed);
        $randKeys = array_rand($seed, 2);

        $chars = '';
        foreach ($randKeys as $key) {
            $chars .= $seed[$key];
        }

        // Generate the serial number
        $egs = [
            '1-' . $predefined[0],  // First part: '1-SILKY'
            '2-' . $predefined[1],  // Second part: '2-V2'
            '3-' . company_id().$chars           // Third part: '3-randomText'
        ];

        return implode('|', $egs);
    }
}
