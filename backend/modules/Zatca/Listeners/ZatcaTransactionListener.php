<?php

namespace Modules\Zatca\Listeners;

use Carbon\Carbon;
use App\Traits\Jobs;
use App\Traits\Modules;
use App\Models\Banking\Transaction;
use Modules\Zatca\Services\ZatcaReportService;
use App\Events\Banking\TransactionCreated;

class ZatcaTransactionListener
{
    use Jobs, Modules;

    protected ZatcaReportService $zatcaReportService;

    public function __construct(ZatcaReportService $zatcaReportService)
    {
        $this->zatcaReportService = $zatcaReportService;
    }

    public function handle(TransactionCreated $event): void
    {
        if (!$this->moduleIsEnabled('zatca')) {
            return;
        }

        $transaction = $event->transaction;

        \Log::info('ZatcaTransactionListener triggered for Transaction ID: ' . $transaction->id . ' with amount: ' . $transaction->amount);

        // Fetch related document if exists
        $document = $transaction->document;

        \Log::info('Related Document: ' . ($document ? $document->id : 'None') . ' with status: ' . ($document ? $document->status : 'N/A'));

        if ($document && in_array($document->status, ['paid', 'processed'])) {
            $this->zatcaReportService->report($document);
        }
    }
}
