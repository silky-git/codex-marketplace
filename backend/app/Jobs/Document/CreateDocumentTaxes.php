<?php

namespace App\Jobs\Document;

use App\Abstracts\Job;
use App\Models\Common\ItemTax;
use App\Interfaces\Job\HasOwner;
use App\Interfaces\Job\HasSource;
use App\Models\Document\Document;
use App\Interfaces\Job\ShouldCreate;
use App\Models\Document\DocumentTax;
use App\Models\Setting\Tax;

class CreateDocumentTaxes extends Job implements HasOwner, HasSource, ShouldCreate
{
    protected $document;

    protected $request;

    public function __construct(Document $document, $request)
    {
        $this->document = $document;
        $this->request = $request;

        parent::__construct($document, $request);
    }

    /**
     * Execute the job.
     *
     * @return mixed
     * @todo type hint after upgrading to PHP 8
     */
    public function handle()
    {


        \DB::transaction(function () {

            $tax_ids = $this->request['document_total_tax'];
            if (is_array($this->request['document_total_tax'])) {
                $tax_ids = array_filter($this->request['document_total_tax'], function ($item) {
                    return !empty($item['tax_id']);
                });
            }

            if (empty($tax_ids)) {
                return false;
            }

            foreach ($tax_ids as $tax) {
                DocumentTax::create([
                    'company_id' => $this->document->company_id,
                    'type' => $this->request['type'],
                    'document_id' => $this->document->id,
                    'tax_id' => $tax['tax_id'],
                    'name' => optional(Tax::find($tax['tax_id']))->name,
                    'amount' => $tax['price'],
                ]);
            }
        });

        return $this->document;
    }
}
