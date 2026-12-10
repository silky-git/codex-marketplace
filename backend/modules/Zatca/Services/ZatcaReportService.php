<?php

namespace Modules\Zatca\Services;

use Carbon\Carbon;
use App\Traits\Jobs;
use App\Traits\Modules;
use App\Models\Document\Document;
use Modules\Zatca\Objects\Client;
use Modules\Zatca\Objects\Seller;
use Illuminate\Support\Facades\DB;
use Modules\Zatca\Objects\Invoice;
use Modules\Zatca\Classes\InvoiceType;
use Modules\Zatca\Classes\PaymentType;
use Modules\Zatca\Models\ZatcaSetting;
use Modules\Zatca\Objects\InvoiceItem;
use Modules\Zatca\Classes\DocumentType;
use Modules\Zatca\Models\ZatcaFailedLog;
use Modules\Zatca\Models\ZatcaSettingKey;
use Modules\Zatca\Jobs\CreateZatcaReportedInvoice;
use Modules\Zatca\Exceptions\ZatcaResponseException;
use Modules\Zatca\Models\ZatcaRepretedInvoice;

class ZatcaReportService
{
    use Jobs, Modules;

    private array $types = ['invoice', 'pos-order', 'credit-note', 'sales-debit-note'];
    private ?string $certification = null;
    private ?string $secret = null;
    private ?string $privateKey = null;

    public function report(Document $document): void
    {
        if (!$this->moduleIsEnabled('zatca')) {
            return;
        }



        try {
            $invoiceType = $this->getInvoiceType($document->type);
            $zatcaSetting = ZatcaSetting::where('company_id', company_id())->first();

            if (!$zatcaSetting || !in_array($document->type, $this->types)) {
                return;
            }

            //check if already reported
            $alreadyReported = ZatcaRepretedInvoice::where('document_id', $document->id)
                ->where('company_id', company_id())
                ->exists();

            if ($alreadyReported) {
                return;
            }

            $this->setCertificationSecret();
            $invoiceItems = $this->mapInvoiceItems($document);
            $billingDetails = $this->getBillingInvoiceDetails($document);

            // ZatcaRepretedInvoice::
            //get the last reported invoice
            $latestInvHash = ZatcaRepretedInvoice::where('company_id', company_id())
                ->latest('id') // Specify the column to sort by if not using timestamps
                ->value('invoice_hash');

            $invoice = new Invoice(
                $document->id,
                $document->document_number,
                $document->uuid ?? '16e78469-64af-406d-9cfd-895e724198f0',
                Carbon::parse($document->issued_at)->toDateString(),
                Carbon::parse($document->issued_at)->toTimeString(),
                $invoiceType,
                PaymentType::CASH,
                $document->amount_without_tax,
                $document->discount,
                $document->amount - $document->amount_without_tax,
                $document->amount,
                $invoiceItems,
                $latestInvHash ?? "NWZlY2ViNjZmZmM4NmYzOGQ5NTI3ODZjNmQ2OTZjNzljMmRiYzIzOWRkNGU5MWI0NjcyOWQ3M2EyN2ZiNTdlOQ==",
                optional($billingDetails)->id,
                null,
                null,
                "SAR",
                optional($billingDetails)->issued_at ? Carbon::parse($billingDetails->issued_at)->toDateString() : null,
                Carbon::parse($document->due_at)->toDateString(),
            );

            $seller = new Seller(
                $zatcaSetting->taxNumber,
                $zatcaSetting->street_name,
                $zatcaSetting->building_number,
                $zatcaSetting->plot_identification,
                $zatcaSetting->city_sub_division,
                $zatcaSetting->city,
                $zatcaSetting->postal_number,
                $zatcaSetting->taxNumber,
                $zatcaSetting->organizationName,
                $this->privateKey,
                $this->certification,
                $this->secret
            );

            $client = new Client(
                $document->contact->name ?? 'customer',
                $document->contact->tax_number ?? '',
                $document->contact->zip_code ?? '24263',
                'street',
                $document->contact->building_no ?? '1234',
                '24263',
                'Riyadh Area',
                'Riyadh',
                'SA'
            );

            $zatcaReport = new ReportInvoiceService($seller, $invoice, $client);
            $response = $this->doReport($document, $zatcaReport, $zatcaSetting);

            dispatch(new CreateZatcaReportedInvoice($response, $document->id, $this->getDocumentType($document)));

            $log = [
                'message' => 'Successfully reported to Zatca',
                'code' => 200,
                'log' => $response ?? [],
                'status' => 'resolved',
            ];

            $this->reportLog($log, $document);
        } catch (ZatcaResponseException $e) {
            $response = [
                'message' => $e->getMessage(),
                'code' => $e->getCode(),
                'log' => $e->response ?? [],
            ];
            $this->reportLog($response, $document);
        }
    }

    private function setCertificationSecret(): void
    {
        $keys = ZatcaSettingKey::where('company_id', company_id())->first();

        if (!$keys) {
            throw new ZatcaResponseException('Zatca keys not found', 404);
        }

        $this->privateKey = $keys->private_key;
        $this->certification = $keys->cert_production ?: $keys->cert_compliance;
        $this->secret = $keys->secret_production ?: $keys->secret_compliance;
    }

    private function getInvoiceType(string $type): string
    {
        return match ($type) {
            'sales-debit-note' => InvoiceType::REFUND_INVOICE,
            'credit-note' => InvoiceType::CREDIT_NOTE,
            default => InvoiceType::TAX_INVOICE,
        };
    }

    private function getDocumentType(Document $document): string
    {
        $relatedType = Document::where('document_number', $document->order_number)
            ->where('type', 'pos-order')
            ->value('type');

        return match (true) {
            $relatedType === 'pos-order' && $document->type === 'credit-note' => DocumentType::SIMPILIFIED,
            $relatedType === 'pos-order' && $document->type === 'sales-debit-note' => DocumentType::SIMPILIFIED_DEBIT_NOTE,
            $document->type === 'pos-order' => DocumentType::SIMPILIFIED,
            default => DocumentType::STANDARD,
        };
    }


    private function doReport(Document $document, ReportInvoiceService $zatcaReport, ZatcaSetting $zatcaSetting)
    {
        $isPosReturnOrDebitNote = Document::where('document_number', $document->order_number)
            ->where('type', 'pos-order')
            ->exists();

        $checkIsSimplified = $document->type === 'pos-order' || $isPosReturnOrDebitNote;

        $documentType = $this->getDocumentType($document);

        if (empty($zatcaSetting->cert_production) && empty($zatcaSetting->secret_production) && empty($zatcaSetting->csid_id_production)) {
            return $zatcaReport->test($documentType);
        }

        return $checkIsSimplified ? $zatcaReport->reporting($documentType) : $zatcaReport->clearance($documentType);
    }

    private function mapInvoiceItems(Document $document): array
    {
        return array_map(fn($item) => new InvoiceItem(
            $item->id,
            $item->name,
            $item->quantity,
            $item->price,
            $item->discount,
            $item->tax,
            15.00,
            ($item->price + $item->tax) * $item->quantity,
            'discount'
        ), $document->items->all());
    }

    private function getBillingInvoiceDetails(Document $document): ?Document
    {
        return Document::where('document_number', $document->order_number)->whereIn('type', ['pos-order', 'invoice'])->first();
    }

    private function reportLog($response, Document $document): void
    {
        // Use firstOrCreate to check if the log already exists and create if not
        ZatcaFailedLog::firstOrCreate(
            [
                'document_id' => $document->id,
                'company_id' => company_id(),
                'error_message' => $response['message'],
            ],
            [
                'document_type' => $document->type,
                'error_code' => $response['code'] ?? null,
                'status' => $response['status'] ?? 'failed',
                'log' => json_encode($response['log'] ?? []),
            ]
        );
    }
}
