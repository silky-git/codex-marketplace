<?php

namespace App\Models\Document;

use Carbon\Carbon;
use App\Traits\Media;
use Ramsey\Uuid\Uuid;
use App\Abstracts\Model;
use App\Http\Controllers\Settings\Invoice;
use App\Traits\DateTime;
use App\Traits\Documents;
use App\Traits\Recurring;
use App\Traits\Currencies;
use App\Models\Setting\Tax;
use Bkwld\Cloner\Cloneable;
use App\Scopes\Document as Scope;
use App\Models\Document\DocumentTax;
use App\Utilities\ZATCA\Tags\Seller;
use App\Utilities\ZATCA\Tags\InvoiceDate;
use Illuminate\Database\Eloquent\Builder;
use App\Models\Common\Media as MediaModel;
use App\Models\Plugins\ItbaVehicle;
use App\Models\Plugins\ItbaVisitor;
use App\Services\ActivityLogLocalizationService;
use App\Utilities\ZATCA\Tags\InvoiceTaxAmount;
use App\Utilities\ZATCA\Tags\InvoiceTotalAmount;
use Modules\Warehouse\Models\DocumentFulfilment;
use Database\Factories\Document as DocumentFactory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Utilities\ZATCA\QrcodeZatacaComplienceGenerator;
use App\Utilities\ZATCA\Tags\TaxNumber as TagsTaxNumber;
use Modules\Inventory\Models\DocumentItem;
use Spatie\Activitylog\Contracts\Activity;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use App\Traits\Modules;
use Modules\Zatca\Helpers\InvoiceHelper;
use Modules\Zatca\Listeners\ZatcaReport;
use Modules\Zatca\Models\ZatcaRepretedInvoice;

class Document extends Model
{
    use HasFactory, Documents, Cloneable, Currencies, DateTime, Media, Recurring , LogsActivity , Modules;

    protected static $logAttributes = ['type', 'document_number','status','issued_at'];
    protected static $logName = 'document';

    public const INVOICE_TYPE = 'invoice';
    public const INVOICE_RECURRING_TYPE = 'invoice-recurring';
    public const BILL_TYPE = 'bill';
    public const BILL_RECURRING_TYPE = 'bill-recurring';
    public const POS_ORDER = 'pos-order';
    public const DEBIT_NOTE_TYPE = 'debit-note';
    public const CREDIT_NOTE_TYPE = 'credit-note';
    public const SALES_DEBIT_NOTE_TYPE = 'sales-debit-note';  // this used for sales debit note which is used for zatca


    protected $table = 'documents';

    protected $appends = ['attachment', 'amount_without_tax', 'discount', 'paid', 'received_at', 'status_label', 'sent_at', 'reconciled', 'contact_location' , 'time','key_value_options','total_tax_amount'];

    protected $dates = ['deleted_at', 'issued_at', 'due_at'];

    protected $fillable = [
        'company_id',
        'type',
        'document_number',
        'uuid',
        'order_number',
        'status',
        'issued_at',
        'due_at',
        'amount',
        'currency_code',
        'currency_rate',
        'category_id',
        'contact_id',
        'contact_name',
        'contact_email',
        'contact_tax_number',
        'contact_phone',
        'contact_address',
        'contact_country',
        'contact_state',
        'contact_zip_code',
        'contact_city',
        'notes',
        'footer',
        'parent_id',
        'created_from',
        'created_by',
        'sync_at',
        'related_purchase_order_id',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'amount' => 'double',
        'currency_rate' => 'double',
    ];

    /**
     * @var array
     */
    public $sortable = ['document_number', 'contact_name', 'amount', 'status', 'issued_at', 'due_at'];

    /**
     * @var array
     */
    public $cloneable_relations = ['items', 'recurring', 'totals'];

    /**
     * The "booted" method of the model.
     *
     * @return void
     */
    protected static function booted()
    {
        static::addGlobalScope(new Scope);

        if(!app()->runningInConsole() && auth()->user()){
            static::addGlobalScope('warehouses', function (Builder $builder) {
                if (!app()->runningInConsole() && !Request()->routeIs('deliverect-order')) {
                    $builder->whereHas('items', function ($query) {
                        return $query->whereHas('item', function ($query) {
                            return $query->whereHas('inventory', function ($query) {
                                return $query->whereIn('warehouse_id', user()->warehouses()->exists()?user()->warehouses()->pluck('id'):[]);
                            })->OrWhereDoesntHave('inventory');
                        })->orWhere('item_type','bundle');
                    })->OrWhereDoesntHave('items');
                }
            });
        }

    }

    public static function boot()
    {
        parent::boot();
        self::creating(function ($model) {
            $uuid = Uuid::uuid4();
            $model->uuid = $uuid->toString();
        });
    }

    public function category()
    {
        return $this->belongsTo('App\Models\Setting\Category')->withoutGlobalScope('App\Scopes\Category')->withDefault(['name' => trans('general.na')]);
    }

    public function children()
    {
        return $this->hasMany('App\Models\Document\Document', 'parent_id');
    }

    public function contact()
    {
        return $this->belongsTo('App\Models\Common\Contact')->withDefault(['name' => trans('general.na')]);
    }

    public function currency()
    {
        return $this->belongsTo('App\Models\Setting\Currency', 'currency_code', 'code');
    }

    public function items()
    {
        return $this->hasMany('App\Models\Document\DocumentItem', 'document_id');
    }
    /**
     * Get all of the documentFufilments for the Document
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function documentFufilments()
    {
        return $this->hasMany(DocumentFulfilment::class, 'document_id');
    }

    public function item_taxes()
    {
        return $this->hasMany('App\Models\Document\DocumentItemTax', 'document_id');
    }

    public function histories()
    {
        return $this->hasMany('App\Models\Document\DocumentHistory', 'document_id');
    }

    public function last_history()
    {
        return $this->hasOne('App\Models\Document\DocumentHistory', 'document_id')->latest()->withDefault([
            'description' => trans('messages.success.added', ['type' => $this->document_number]),
            'created_at' => $this->created_at
        ]);
    }

    public function parent()
    {
        return $this->belongsTo('App\Models\Document\Document', 'parent_id')->isRecurring();
    }

    public function payments()
    {
        return $this->transactions();
    }

    public function recurring()
    {
        return $this->morphOne('App\Models\Common\Recurring', 'recurable');
    }

    public function totals()
    {
        return $this->hasMany('App\Models\Document\DocumentTotal', 'document_id');
    }

    public function transactions()
    {
        return $this->hasMany('App\Models\Banking\Transaction', 'document_id');
    }

    public function totals_sorted()
    {
        return $this->totals()->orderBy('sort_order');
    }

    public function scopeLatest(Builder $query): Builder
    {
        return $query->orderBy('issued_at', 'desc');
    }

    public function scopeNumber(Builder $query, string $number): Builder
    {
        return $query->where('document_number', '=', $number);
    }

    public function scopeDue(Builder $query, $date): Builder
    {
        return $query->whereDate('due_at', '=', $date);
    }

    public function scopeStatus(Builder $query, string $status): Builder
    {
        return $query->where($this->qualifyColumn('status'), '=', $status);
    }

    public function scopeAccrued(Builder $query): Builder
    {
        return $query->whereNotIn($this->qualifyColumn('status'), ['draft', 'cancelled']);
    }

    public function scopePaid(Builder $query): Builder
    {
        return $query->where($this->qualifyColumn('status'), '=', 'paid');
    }

    public function scopeNotPaid(Builder $query): Builder
    {
        return $query->where($this->qualifyColumn('status'), '<>', 'paid');
    }

    public function scopeFuture(Builder $query): Builder
    {
        return $query->whereIn($this->qualifyColumn('status'), $this->getDocumentStatusesForFuture());
    }

    public function scopeType(Builder $query, string $type): Builder
    {
        return $query->where($this->qualifyColumn('type'), '=', $type);
    }

    public function scopeInvoice(Builder $query): Builder
    {
        return $query->where($this->qualifyColumn('type'), '=', self::INVOICE_TYPE);
    }

    public function scopeDebitNote(Builder $query)
    {
        return $query->where($this->qualifyColumn('type'), '=', Document::DEBIT_NOTE_TYPE);
    }

    public function scopeCreditNote(Builder $query)
    {
        return $query->where($this->qualifyColumn('type'), '=', Document::CREDIT_NOTE_TYPE);
    }

    public function scopeSaleDebitNote(Builder $query): Builder
    {
        return $query->where($this->qualifyColumn('type'), '=', self::SALES_DEBIT_NOTE_TYPE);
    }

    public function scopeInvoiceRecurring(Builder $query): Builder
    {
        return $query->where($this->qualifyColumn('type'), '=', self::INVOICE_RECURRING_TYPE);
    }

    public function scopeBill(Builder $query): Builder
    {
        return $query->where($this->qualifyColumn('type'), '=', self::BILL_TYPE);
    }

    public function scopeBillRecurring(Builder $query): Builder
    {
        return $query->where($this->qualifyColumn('type'), '=', self::BILL_RECURRING_TYPE);
    }

    /**
     * @inheritDoc
     *
     * @param  Document $src
     * @param  boolean $child
     */
    public function onCloning($src, $child = null)
    {
        if (app()->has(\App\Console\Commands\RecurringCheck::class)) {
            $type = $this->getRealTypeOfRecurringDocument($src->type);
        } else {
            $type = $src->type;
        }

        $this->status          = 'draft';
        $this->document_number = $this->getNextDocumentNumber($type);
    }

    public function getSentAtAttribute(string $value = null)
    {
        $sent = $this->histories()->where('document_histories.status', 'sent')->first();

        return $sent->created_at ?? null;
    }

    public function getReceivedAtAttribute(string $value = null)
    {
        $received = $this->histories()->where('document_histories.status', 'received')->first();

        return $received->created_at ?? null;
    }

    /**
     * Get the current balance.
     *
     * @return string
     */
    public function getAttachmentAttribute($value = null)
    {
        if (!empty($value) && !$this->hasMedia('attachment')) {
            return $value;
        } elseif (!$this->hasMedia('attachment')) {
            return false;
        }

        return $this->getMedia('attachment')->all();
    }

    public function delete_attachment()
    {
        if ($attachments = $this->attachment) {
            foreach ($attachments as $file) {
                MediaModel::where('id', $file->id)->delete();
            }
        }
    }

    /**
     * Get the discount percentage.
     *
     * @return string
     */
    public function getDiscountAttribute()
    {
        $percent = 0;

        $discount = $this->totals->where('code', 'discount')->makeHidden('title')->pluck('amount')->first();

        if ($discount) {
            $sub_total = $this->totals->where('code', 'sub_total')->makeHidden('title')->pluck('amount')->first();

            $percent = number_format((($discount * 100) / $sub_total), 0);
        }

        return $percent;
    }

    /**
     * Get the paid amount.
     *
     * @return string
     */
    public function getPaidAttribute()
    {
        if (empty($this->amount)) {
            return false;
        }

        $paid = 0;

        $code = $this->currency_code;
        $rate = $this->currency_rate;
        $precision = config('money.' . $code . '.precision');

        if ($this->transactions->count()) {
            foreach ($this->transactions as $transaction) {
                $amount = $transaction->amount;

                if ($code != $transaction->currency_code) {
                    $amount = $this->convertBetween($amount, $transaction->currency_code, $transaction->currency_rate, $code, $rate);
                }

                $paid += $amount;
            }
        }

        return round($paid, $precision);
    }

    /**
     * Get the reconcilation status.
     *
     * @return integer
     */
    public function getReconciledAttribute()
    {
        if (empty($this->amount)) {
            return 0;
        }

        $reconciled = $reconciled_amount = 0;

        $code = $this->currency_code;
        $rate = $this->currency_rate;
        $precision = config('money.' . $code . '.precision');

        if ($this->transactions->count()) {
            foreach ($this->transactions as $transaction) {
                $amount = $transaction->amount;

                if ($code != $transaction->currency_code) {
                    $amount = $this->convertBetween($amount, $transaction->currency_code, $transaction->currency_rate, $code, $rate);
                }

                if ($transaction->reconciled) {
                    $reconciled_amount = +$amount;
                }
            }
        }

        if (bccomp(round($this->amount, $precision), round($reconciled_amount, $precision), $precision) === 0) {
            $reconciled = 1;
        }

        return $reconciled;
    }

    /**
     * Get the not paid amount.
     *
     * @return string
     */
    public function getAmountDueAttribute()
    {
        $precision = config('money.' . $this->currency_code . '.precision');

        return round($this->amount - $this->paid, $precision);
    }

    /**
     * Get the status label.
     *
     * @return string
     */
    public function getStatusLabelAttribute()
    {
        return match ($this->status) {
            'paid'      => 'text-white bg-schemePrimary-green',
            'finalized' => 'text-white bg-schemeTertiary-purple',
            'partial'   => 'text-white bg-green-700',
            'sent'      => 'text-white bg-schemePrimary-blue',
            'received'  => 'text-white bg-schemePrimary-blue',
            'viewed'    => 'text-white bg-blue-700',
            'cancelled' => 'text-white bg-black',
            'pending'   => 'text-white bg-schemeSecondary-yellow',
            'processed' => 'text-white bg-schemeSecondary-yellow',
            'billed'    => 'text-white bg-schemePrimary-blue',
            default     => 'text-white bg-schemeTertiary-purple',
        };
    }

    /**
     * Get the recurring status label.
     *
     * @return string
     */
    public function getRecurringStatusLabelAttribute()
    {
        return match ($this->recurring->status) {
            'active'    => 'status-partial',
            'ended'     => 'status-success',
            default     => 'status-success',
        };
    }

    /**
     * Get the amount without tax.
     *
     * @return string
     */
    public function getAmountWithoutTaxAttribute()
    {
        $amount = $this->amount;

        $this->totals->where('code', 'tax')->each(function ($total) use (&$amount) {
            $tax = Tax::name($total->name)->first();

            if (!empty($tax) && ($tax->type == 'withholding')) {
                return;
            }

            $amount -= $total->amount;
        });

        return $amount;
    }

    public function getTemplatePathAttribute($value = null)
    {
        return $value ?: 'sales.invoices.print_' . setting('invoice.template');
    }

    public function getContactLocationAttribute()
    {
        $location = [];

        if ($this->contact_city) {
            $location[] = $this->contact_city;
        }

        if ($this->contact_zip_code) {
            $location[] = $this->contact_zip_code;
        }

        if ($this->contact_state) {
            $location[] = $this->contact_state;
        }

        if ($this->contact_country) {
            $location[] = trans('countries.' . $this->contact_country);
        }

        return implode(', ', $location);
    }

    /**
     * Get the line actions.
     *
     * @return array
     */
    public function getLineActionsAttribute()
    {
        $actions = [];

        $group = config('type.document.' . $this->type . '.group');
        $prefix = config('type.document.' . $this->type . '.route.prefix');
        $permission_prefix = config('type.document.' . $this->type . '.permission.prefix');
        $translation_prefix = config('type.document.' . $this->type . '.translation.prefix');

        if($this->type == 'pos-order'){
            $prefix = 'pos.'.config('type.document.' . $this->type . '.route.prefix');
        }

        if (empty($prefix)) {
            return $actions;
        }

        try {
            $actions[] = [
                'title' => trans('general.show'),
                'icon' => 'visibility',
                'url' => route($prefix . '.show', $this->id),
                'permission' => 'read-' . $group . '-' . $permission_prefix,
                'attributes' => [
                    'id' => 'index-more-actions-show-' . $this->id,
                ],
            ];
        } catch (\Exception $e) {
        }

        try {
            if(!in_array($this->type, [self::INVOICE_TYPE, self::POS_ORDER, self::CREDIT_NOTE_TYPE])){

                if (!$this->reconciled && $this->created_from != 'salla::ui') {
                    $actions[] = [
                        'title' => trans('general.edit'),
                        'icon' => 'edit',
                        'url' => route($prefix . '.edit', $this->id),
                        'permission' => 'update-' . $group . '-' . $permission_prefix,
                        'attributes' => [
                            'id' => 'index-more-actions-edit-' . $this->id,
                        ],
                    ];
                }
            }
        } catch (\Exception $e) {
        }

        try {
            $actions[] = [
                'title' => trans('general.duplicate'),
                'icon' => 'file_copy',
                'url' => route($prefix . '.duplicate', $this->id),
                'permission' => 'create-' . $group . '-' . $permission_prefix,
                'attributes' => [
                    'id' => 'index-more-actions-duplicate-' . $this->id,
                ],
            ];
        } catch (\Exception $e) {
        }

        if ($this->status != 'cancelled') {
            try {
                $actions[] = [
                    'title' => trans('general.print'),
                    'icon' => 'print',
                    'url' => route($prefix . '.print', $this->id),
                    'permission' => 'read-' . $group . '-' . $permission_prefix,
                    'attributes' => [
                        'id' => 'index-more-actions-print-' . $this->id,
                        'target' => '_blank',
                    ],
                ];
            } catch (\Exception $e) {
            }
        }

        try {
            $actions[] = [
                'title' => trans('general.download_pdf'),
                'icon' => 'picture_as_pdf',
                'url' => route($prefix . '.pdf', $this->id),
                'permission' => 'read-' . $group . '-' . $permission_prefix,
                'attributes' => [
                    'id' => 'index-more-actions-pdf-' . $this->id,
                    'target' => '_blank',
                ],
            ];
        } catch (\Exception $e) {
        }

        if (!str_contains($this->type, 'recurring')) {
            if ($this->status != 'cancelled') {
                $actions[] = [
                    'type' => 'divider',
                ];

                try {
                    $actions[] = [
                        'type' => 'button',
                        'title' => trans('general.share_link'),
                        'icon' => 'share',
                        'url' => route('modals.' . $prefix . '.share.create', $this->id),
                        'permission' => 'read-' . $group . '-' . $permission_prefix,
                        'attributes' => [
                            'id' => 'index-more-actions-share-link-' . $this->id,
                            '@click' => 'onShareLink("' . route('modals.' . $prefix . '.share.create', $this->id) . '")',
                        ],
                    ];
                } catch (\Exception $e) {
                }

                try {
                    if (!empty($this->contact) && $this->contact->email && $this->type == 'invoice') {
                        $actions[] = [
                            'type' => 'button',
                            'title' => trans('invoices.send_mail'),
                            'icon' => 'email',
                            'url' => route('modals.' . $prefix . '.emails.create', $this->id),
                            'permission' => 'read-' . $group . '-' . $permission_prefix,
                            'attributes' => [
                                'id'        => 'index-more-actions-send-email-' . $this->id,
                                '@click'    => 'onEmail("' . route('modals.' . $prefix . '.emails.create', $this->id) . '")',
                            ],
                        ];
                    }
                } catch (\Exception $e) {
                }
            }

            $actions[] = [
                'type' => 'divider',
            ];

            if(!in_array($this->type, [self::INVOICE_TYPE, self::POS_ORDER, self::CREDIT_NOTE_TYPE])){

                if ($this->status != 'cancelled') {
                    try {
                        $actions[] = [
                            'title' => trans('general.cancel'),
                            'icon' => 'cancel',
                            'url' => route($prefix . '.cancelled', $this->id),
                            'permission' => 'update-' . $group . '-' . $permission_prefix,
                            'attributes' => [
                                'id' => 'index-more-actions-cancel-' . $this->id,
                            ],
                        ];
                    } catch (\Exception $e) {
                    }

                    $actions[] = [
                        'type' => 'divider',
                    ];
                }

                try {
                    $actions[] = [
                        'type' => 'delete',
                        'icon' => 'delete',
                        'title' => $translation_prefix,
                        'route' => $prefix . '.destroy',
                        'permission' => 'delete-' . $group . '-' . $permission_prefix,
                        'model' => $this,
                    ];
                } catch (\Exception $e) {
                }
            }
        } else {
            try {
                $actions[] = [
                    'title' => trans('general.end'),
                    'icon' => 'block',
                    'url' => route($prefix . '.end', $this->id),
                    'permission' => 'update-' . $group . '-' . $permission_prefix,
                ];
            } catch (\Exception $e) {
            }
        }

        return $actions;
    }

    /**
     * Retrieve the model for a bound value.
     *
     * @param  mixed  $value
     * @param  string|null  $field
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function resolveRouteBinding($value, $field = null)
    {
        $query = $this->where('id', $value);

        if (request()->route()->hasParameter('recurring_invoice')) {
            $query->invoiceRecurring();
        }

        if (request()->route()->hasParameter('recurring_bill')) {
            $query->billRecurring();
        }

        return $query->firstOrFail();
    }

    protected static function newFactory(): Factory
    {
        return DocumentFactory::new();
    }

    public function getZATCAQrCodeStringAttribute()
    {

        $zatcaReportedInv = ZatcaRepretedInvoice::where('document_id', $this->id)->first();

        if (!empty($zatcaReportedInv)) {
            $get_qr_base64 =  InvoiceHelper::getQRCodeFromXML(base64_decode($zatcaReportedInv->invoice_base_64) ?? null);

            if (!empty($get_qr_base64)) {
                return ($get_qr_base64);
            }
        }

        $data = [
            new Seller(company()->name),
            new TagsTaxNumber(company()->tax_number),
            new InvoiceDate($this->issued_at),
            new InvoiceTotalAmount($this->amount),
            new InvoiceTaxAmount($this->totals()->where('code', 'tax')->sum('amount'))
        ];


        return QrcodeZatacaComplienceGenerator::fromArray($data)->toBase64();
    }

    public function getTimeAttribute()
{
    $timezone = setting('localisation.timezone') ?: config('app.timezone', 'UTC');

    return \Carbon\Carbon::parse($this->issued_at . ' UTC')
        ->tz($timezone)
        ->format('H:i:s');
}

    public function options()
    {
        return $this->hasMany(DocumentOptions::class , 'document_id' , 'id');
    }

    function getKeyValueOptionsAttribute()  {
        $options = $this->options ;
        $options = $options->pluck('value','key');
        return $options;
    }

    public function creditNoteDocuments()
    {
        return $this->hasMany(Document::class, 'order_number', 'document_number')->where('type', 'credit-note');
    }

    public function orders()
    {
//        return $this->hasManyThrough()
    }
    public function documentTaxes()
    {
        return $this->hasMany(DocumentTax::class, 'document_id');
    }

    public function inventoryDocumentItems()
    {
        return $this->hasMany(DocumentItem::class , 'document_id');
    }


    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['type', 'document_number','status','issued_at'])
            ->useLogName('document')
            ->setDescriptionForEvent(function (string $eventName) {
                $localizationService = app(ActivityLogLocalizationService::class);
                return $localizationService->getLocalizedDescription($eventName, $this->document_number, 'document');
            })->logOnlyDirty();
    }

    public function getTotalTaxAmountAttribute()
    {
        return $this->totals()->where('code','tax')->sum('amount');
    }

    public function itbaVisitors()
    {
        return $this->hasMany(ItbaVisitor::class, 'document_id');
    }

    public function itbaVehicles()
    {
        return $this->hasMany(ItbaVehicle::class, 'document_id');
    }

    public function scopeSearchArabic($query, $searchTerm)
{
    return $query->where(function($q) use ($searchTerm) {
        $q->where('document_number', 'LIKE', '%' . $searchTerm . '%')

        ->orWhereHas('contact', function($contactQuery) use ($searchTerm) {
            $contactQuery->where('name', 'LIKE', '%' . $searchTerm . '%')
                        ->orWhereRaw('JSON_UNQUOTE(JSON_EXTRACT(name, "$.\"ar-SA\"")) LIKE ?', ['%' . $searchTerm . '%']);
        })
        ->orWhereYear('due_at', '=', $searchTerm);
    });
}



}
