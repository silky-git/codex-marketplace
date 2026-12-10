<?php

namespace Modules\Zatca\Models;

use App\Abstracts\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Akaunting\Sortable\Traits\Sortable;
use App\Traits\DateTime;
use App\Traits\Owners;
use App\Traits\Sources;
use App\Traits\Tenants;
use GeneaLabs\LaravelModelCaching\Traits\Cachable;
use Lorisleiva\LaravelSearchString\Concerns\SearchString;
use OwenIt\Auditing\Auditable as AuditingAuditable;

class ZatcaFailedLog extends Model
{

    protected $table = 'zatca_failed_logs';


    protected $appends = ['invoice_link'];

    protected $fillable = [
        'document_id',
        'document_type',
        'company_id',
        'error_message',
        'error_code',
        'log',
        'status',
    ];

    const STATUS_PENDING = 'pending';
    const STATUS_FAILED = 'failed';
    const STATUS_RESOLVED = 'resolved';


    public function document()
    {
        return $this->belongsTo('App\Models\Document\Document');
    }


    //create invoice link atr 
    public function getInvoiceLinkAttribute()
    {
        return match ($this->document_type) {
            'invoice' => route('invoices.show', $this->document_id),
            'pos-order' => route('pos.orders.show', $this->document_id),
            'sales-debit-note' => route('credit-debit-notes.sales-debit-notes.show', $this->document_id),
            'credit-note' => route('credit-debit-notes.credit-notes.show', $this->document_id),
            default => '#',
        };
    }
}
