<?php

namespace Modules\Zatca\Listeners;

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
use Modules\Zatca\Models\ZatcaSettingKey;
use Modules\Zatca\Services\ZatcaReportService;
use Modules\Zatca\Services\ReportInvoiceService;
use App\Events\Document\DocumentCreated;
use App\Events\Document\DocumentUpdated;
use Modules\Zatca\Jobs\CreateZatcaReportedInvoice;
use Modules\Zatca\Exceptions\ZatcaResponseException;

class ZatcaReport
{
    use Jobs, Modules;

    protected ZatcaReportService $zatcaReportService;

    public function __construct(ZatcaReportService $zatcaReportService)
    {
        $this->zatcaReportService = $zatcaReportService;
    }


    public function handle(DocumentCreated|DocumentUpdated $event): void
    {
        if (!$this->moduleIsEnabled('zatca')) {
            return;
        }

        $document = $event->document;

        \Log::info('ZatcaReport Listener triggered for Document ID: ' . $document->id . ' with status: ' . $document->status);

        if (!in_array($document->status, ['paid', 'processed'])) {
            return;
        }

        $this->zatcaReportService->report($document);
    }
}
