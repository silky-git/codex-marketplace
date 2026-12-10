<?php

namespace Modules\CreditDebitNotes\Models;

use App\Models\Document\Document;
use Illuminate\Database\Eloquent\Builder;
use Modules\CreditDebitNotes\Traits\Actions;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Modules\CreditDebitNotes\Models\SalesDebitNoteDetails;

class SalesDebitNote extends Document
{
    use Actions;

    public const TYPE = self::SALES_DEBIT_NOTE_TYPE;


    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
        $this->addCloneableRelation('details');
    }

    protected static function booted()
    {
        static::addGlobalScope(self::SALES_DEBIT_NOTE_TYPE, function (Builder $builder) {
            $builder->where('type', self::SALES_DEBIT_NOTE_TYPE);
        });
    }

    public function details(): HasOne
    {
        return $this->hasOne(SalesDebitNoteDetails::class, 'document_id');
    }

    public function invoice(): ?Document
    {
        return Document::withoutGlobalScope(self::SALES_DEBIT_NOTE_TYPE)
            ->invoice()
            ->find($this->invoice_id);
    }

    public function transactions()
    {
        return $this->hasMany('App\Models\Banking\Transaction', 'document_id')
            ->where('type', 'credit_note_refund');
    }

    public function credits_transactions()
    {
        return $this->hasMany('Modules\CreditDebitNotes\Models\SalesDebitNotesTransaction', 'document_id')
            ->where('type', 'income');
    }

    public function getTemplatePathAttribute($value = null)
    {
        return $value ?: 'credit-debit-notes::credit_notes.print_' . setting('credit-debit-notes.credit_note.template', 'default');
    }


    public function getStatusLabelAttribute(): string
    {
        if ($this->status == 'sent') {
            return 'bg-schemePrimary-blue text-white';
        }

        return parent::getStatusLabelAttribute();
    }

    public function getInvoiceIdAttribute(): ?int
    {
        return $this->details ? $this->details->invoice_id : null;
    }


    public function getInvoiceNumberAttribute(): string
    {
        $invoice = $this->invoice();

        return $invoice ? $invoice->document_number : '';
    }


}
