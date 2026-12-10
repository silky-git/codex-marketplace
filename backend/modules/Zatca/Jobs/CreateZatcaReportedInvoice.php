<?php

namespace Modules\Zatca\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Modules\Zatca\Models\ZatcaRepretedInvoice;

class CreateZatcaReportedInvoice implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private $response;
    private $documentId;
    private $documentType;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($response,$documentId,$documentType)
    {
        $this->response=$response;
        $this->documentId=$documentId;
        $this->documentType=$documentType;

    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        ZatcaRepretedInvoice::updateOrCreate([
            'company_id'          =>       company_id(),
            'document_id'         =>       $this->documentId
            ]
            ,[
            'status'              =>       $this->response['reportingStatus'] ?? $this->response['clearanceStatus'],
            'invoice_type'        =>       $this->documentType,
            'invoice_base_64'     =>       $this->response['clearedInvoice'],
            'invoice_hash'        =>       $this->response['invoiceHash'],
        ]);
    }
}
