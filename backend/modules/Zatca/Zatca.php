<?php

namespace Modules\Zatca;

use Modules\Zatca\Classes\DocumentType;
use Modules\Zatca\Helpers\ConfigHelper;
use Modules\Zatca\Objects\Client;
use Modules\Zatca\Objects\Invoice;
use Modules\Zatca\Objects\Seller;
use Modules\Zatca\Objects\Setting;
use Modules\Zatca\Services\ReportInvoiceService;
use Modules\Zatca\Services\SettingService;

class Zatca
{
    /**
     * generate zatca setting.
     *
     * @param  Setting $setting
     * @return object
     */
    public static function generateZatcaSetting(Setting $setting): object
    {
        return (new SettingService($setting))->generate();
    }

    /**
     * report standard invoice.
     *
     * @param Setting   $seller
     * @param  Invoice   $invoice
     * @param  Client    $client
     * @return array
     */
    public static function reportStandardInvoice(Seller $seller, Invoice $invoice, Client $client): array
    {
        if(ConfigHelper::isProduction()) {
            return (new ReportInvoiceService($seller, $invoice, $client))->clearance();
        }
        else {
            return (new ReportInvoiceService($seller, $invoice, $client))->test(DocumentType::STANDARD);
        }
    }

    /**
     * report simplified invoice.
     *
     * @param Setting   $seller
     * @param  Invoice   $invoice
     * @param  Client    $client
     * @return array
     */
    public static function reportSimplifiedInvoice(Seller $seller, Invoice $invoice, Client $client = null): array
    {
        if(ConfigHelper::isProduction()) {
            return (new ReportInvoiceService($seller, $invoice, $client))->reporting();
        }
        else {
            return (new ReportInvoiceService($seller, $invoice, $client))->test(DocumentType::SIMPILIFIED);
        }
    }

    /**
     * calculate simplified invoice.
     *
     * @param  Setting   $seller
     * @param  Invoice   $invoice
     * @param  Client    $client
     * @return array
     */
    public static function calculateSimplifiedInvoice(Seller $seller, Invoice $invoice, Client $client = null): array
    {
        return (new ReportInvoiceService($seller, $invoice, $client))->calculate(DocumentType::SIMPILIFIED);
    }
}
