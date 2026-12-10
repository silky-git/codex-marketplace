<?php

namespace Modules\Warehouse\Models;

use App\Abstracts\Model;
use App\Models\Auth\User;
use App\Models\Document\Document;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Inventory\Models\Warehouse;
use Modules\Warehouse\Enums\DocumentFulfillmentsStatus;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Log;
use Modules\Inventory\Models\TransferOrder;
use Modules\Warehouse\Enums\FulfillmentItemStatus;
use Modules\Warehouse\Enums\FulfillmentTimelines;
use Modules\Warehouse\Observers\DocumentFulfillmentObserver;

class DocumentFulfillment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'company_id',
        'warehouse_id',
        'document_id',
        'prepare_date',
        'name',
        'assigned_user_id',
        'created_by',
        'status',
        'delivery_type',
        'carrier',
        'tracking_number',
        'document_type',
    ];

    /**
     * The "booted" method of the model.
     *
     * @return void
     */
    protected static function booted()
    {
        self::observe(DocumentFulfillmentObserver::class);
    }


    /**
     * The attributes that should be cast
     *
     * @var array
     */
    protected $casts = [
        'created_at' => 'datetime:Y-m-d H:i:s'
    ];

    protected $appends = ['permissions'];

    /**
     * Checks item permissions
     * @return Attribute
     */
    public function permissions(): Attribute
    {
        return Attribute::make(
            get: function () {
                return (object) [
                    'can_be_picked' => ($this->assigned_user_id == user_id() && $this->status == DocumentFulfillmentsStatus::PICKING->value) ? true : false,
                    'can_be_ready_to_pick' => ($this->assigned_user_id == user_id() && $this->status == DocumentFulfillmentsStatus::READY_PICKING->value) ? true : false,
                    'can_be_packed' => ($this->assigned_user_id == user_id() && $this->status == DocumentFulfillmentsStatus::PACKING->value) ? true : false,
                    'can_be_ready_to_pack' => ($this->assigned_user_id == user_id() && $this->status == DocumentFulfillmentsStatus::READY_PACKING->value) ? true : false,
                    'can_be_shipped' => ($this->assigned_user_id == user_id() && $this->status == DocumentFulfillmentsStatus::SHIPPING->value) ? true : false,
                    'can_be_ready_to_ship' => ($this->assigned_user_id == user_id() && $this->status == DocumentFulfillmentsStatus::READY_SHIPPING->value) ? true : false,
                ];
            },
        );
    }
    /**
     * Counts item quantity
     * @return Attribute
     */
    public function quantity(): Attribute
    {
        return Attribute::make(
            get: function () {
                return array_reduce(collect($this->items)->toArray(), function ($sum, $itemTwo) {
                    return $sum + $itemTwo['quantity'];
                }, 0);
            },
        );
    }
    /**
     * Counts picked item quantity
     * @return Attribute
     */
    public function pickedQuantity(): Attribute
    {
        return Attribute::make(
            get: function () {
                return array_reduce(collect($this->items)->toArray(), function ($sum, $itemTwo) {
                    return $sum + $itemTwo['picked_quantity'];
                }, 0);
            },
        );
    }
    /**
     * Return Fulfill Date
     * @return Attribute
     */
    public function fulfillDate(): Attribute
    {
        return Attribute::make(
            get: function () {
                return collect($this->timelines)
                    ->where('type', FulfillmentTimelines::END_SHIPPING->value)
                    ->first()->created_at ?? null;
            },
        );
    }

    /**
     * Assigned User name
     * @return null|string
     */
    public function assignedUserName()
    {
        return (!is_null($this->assigned_user_id))
            ? User::whereId($this->assigned_user_id)->value('name')
            : null;
    }

    /**
     * Get the document that owns the DocumentFulfillment
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function document()
    {
      return $this->documentable();
    }

    /**
     * Get the warehouse associated with the DocumentFulfillment
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function warehouse()
    {
        return $this->hasOne(Warehouse::class, 'id', 'warehouse_id');
    }

    /**
     * Get all of the comments for the DocumentFulfillment
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function comments()
    {
        return $this->hasMany(DocumentFulfillmentComment::class, 'document_fulfillment_id');
    }

    /**
     * Get all of the timelines for the DocumentFulfillment
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function timelines()
    {
        return $this->hasMany(DocumentFulfillmentTimeline::class, 'document_fulfillment_id');
    }

    /**
     * Get all of the items for the DocumentFulfilment
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function items()
    {
        return $this->hasMany(DocumentFulfillmentItem::class, 'document_fulfillment_id');
    }

    /**
     * Get all of the pack_units for the DocumentFulfillment
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function pack_units()
    {
        return $this->hasMany(FulfillmentPackUnit::class, 'document_fulfillment_id');
    }

    /**
     * Create a new factory instance for the model.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    protected static function newFactory()
    {
        // return \Modules\Warehouse\Database\Factories\DocumentFulfillment::new();
    }

    ## QUERY SCOPES
    /**
     * Scope a query to load data table.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeLoadTable($query): \Illuminate\Database\Eloquent\Builder
    {
        $query = $query->where('company_id', company_id());

        $query = $this->textSearch($query);

        $query = $this->tableQuerySearch($query);

        return $query->withTableRelations();
    }

    /**
     * Scope a query to load data table.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeLoadApiTable($query): \Illuminate\Database\Eloquent\Builder
    {
        $query = $query->where('company_id', company_id());

        $query = $this->textSearch($query);

        $query = $this->apiTableQuerySearch($query);

        $query = (request()->has('status') && request()->status == 'pending') ?
            $query->where(function ($query) {
                $query->where('assigned_user_id', user_id())
                    ->orWhereNull('assigned_user_id');
            })
            : $query;


        return $query->select('id', 'name', 'status', 'created_at', 'warehouse_id', 'document_id', 'assigned_user_id')->with([
            'document' => function ($q) {
                $q->select('id', 'document_number', 'type', 'contact_id', 'contact_name');
            },
            'warehouse' => function ($q) {
                $q->select('id', 'name');
            },
        ]);
    }

    /**
     * Scope a query to load data table.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeLoadApiPickingAndWaiting($query): \Illuminate\Database\Eloquent\Builder
    {
        $query = $query->where('company_id', company_id());

        $query = $this->textSearch($query);

        $query = $query->where('assigned_user_id', user_id())
            ->whereIn('status', [
                DocumentFulfillmentsStatus::PICKING->value,
                DocumentFulfillmentsStatus::READY_PICKING->value,
                DocumentFulfillmentsStatus::PENDING->value,
            ]);

        return $query->select('id', 'name', 'status', 'created_at', 'warehouse_id', 'document_id', 'assigned_user_id')->with([
            'document' => function ($q) {
                $q->select('id', 'document_number', 'type', 'contact_id', 'contact_name');
            },
            'warehouse' => function ($q) {
                $q->select('id', 'name');
            },
        ]);
    }

    /**
     * Search query builder for table (index page).
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    private function tableQuerySearch($query): \Illuminate\Database\Eloquent\Builder
    {
        if (
            request()->has('status')
            && in_array(request()->status, ['all', 'pending', 'picking', 'packing', 'shipping', 'fulfilled'])
        ) {
            $query = match (request()->status) {
                'pending' => $query->where('status', 'pending'),
                'picking' => $query->where('status', 'picking')->orWhere('status', 'ready_picking'),
                'packing' => $query->where('status', 'packing')->orWhere('status', 'ready_packing'),
                'shipping' => $query->where('status', 'shipping')->orWhere('status', 'ready_shipping'),
                'fulfilled' => $query->where('status', 'fulfilled'),
                default => $query
            };
        }

        if (request()->has('name') && !empty(request()->name)) {
            $query = $query->where('name', 'LIKE', '%' . request()->name . '%');
        }

        if (request()->has('assigned_user') && !empty(request()->assigned_user)) {
            $query = $query->where('assigned_user_id', (int) request()->assigned_user);
        }

        if (request()->has('prepare_date') && !empty(request()->prepare_date)) {
            if (in_array(request()->prepare_date, ['today', 'this_week', 'this_month', 'this_year'])) {
                $query = match (request()->prepare_date) {
                    'today' => $query->whereDate('prepare_date', date('Y-m-d')),
                    'this_week' => $query->whereBetween('prepare_date', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]),
                    'this_month' => $query->whereMonth('prepare_date', now()->year),
                    'this_year' => $query->whereYear('prepare_date', now()->year),
                    default => $query
                };
            } else {
                $date_array = explode("$$", request()->prepare_date);
                $date_from = (!empty($date_array[0])) ? Carbon::parse($date_array[0])->format('Y-m-d') : now()->format('Y-m-d');
                $date_to = (!empty($date_array[1])) ?  Carbon::parse($date_array[1])->format('Y-m-d') : now()->format('Y-m-d');

                $query = $query->whereBetween('prepare_date', [$date_from, $date_to]);
            }
        }

        if (request()->has('create_date') && !empty(request()->create_date)) {
            $query = $query->whereDate('created_at', Carbon::parse(request()->create_date)->format('Y-m-d'));
        }

        return $query;
    }

    /**
     * Search query builder for table (API routes).
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    private function apiTableQuerySearch($query): \Illuminate\Database\Eloquent\Builder
    {
        if (
            request()->has('status')
            && in_array(request()->status, ['all', 'pending', 'picking', 'packing', 'shipping', 'fulfilled'])
        ) {
            $query = match (request()->status) {
                'pending' => $query->where('status', 'pending'),
                'picking' => $query->where('status', 'picking')->orWhere('status', 'ready_picking'),
                'packing' => $query->where('status', 'packing')->orWhere('status', 'ready_packing'),
                'shipping' => $query->where('status', 'shipping')->orWhere('status', 'ready_shipping'),
                'fulfilled' => $query->where('status', 'fulfilled'),
                default => $query
            };
        }

        if (
            request()->has('assigned_user') && !empty(request()->assigned_user)
            && request()->status !== 'pending'
        ) {
            $query = $query->where('assigned_user_id', (int) request()->assigned_user);
        }

        if (request()->has('name') && !empty(request()->name)) {
            $query = $query->where('name', 'LIKE', '%' . request()->name . '%');
        }

        if (request()->has('prepare_date') && !empty(request()->prepare_date)) {
            if (in_array(request()->prepare_date, ['today', 'this_week', 'this_month', 'this_year'])) {
                $query = match (request()->prepare_date) {
                    'today' => $query->whereDate('prepare_date', date('Y-m-d')),
                    'this_week' => $query->whereBetween('prepare_date', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]),
                    'this_month' => $query->whereMonth('prepare_date', now()->year),
                    'this_year' => $query->whereYear('prepare_date', now()->year),
                    default => $query
                };
            } else {
                $date_array = explode("$$", request()->prepare_date);
                $date_from = (!empty($date_array[0])) ? Carbon::parse($date_array[0])->format('Y-m-d') : now()->format('Y-m-d');
                $date_to = (!empty($date_array[1])) ?  Carbon::parse($date_array[1])->format('Y-m-d') : now()->format('Y-m-d');

                $query = $query->whereBetween('prepare_date', [$date_from, $date_to]);
            }
        }

        if (request()->has('create_date') && !empty(request()->create_date)) {
            $query = $query->whereDate('created_at', Carbon::parse(request()->create_date)->format('Y-m-d'));
        }

        return $query;
    }

    /**
     * Scope a query to load data table relations.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeWithTableRelations($query): \Illuminate\Database\Eloquent\Builder
    {
        $query = $query->with([
            'document' => function ($q) {
                $q->select('id', 'document_number', 'type', 'contact_id', 'contact_name');
            },
            'warehouse' => function ($q) {
                $q->select('id', 'name');
            },
            'pack_units',
            'timelines'
        ]);

        return $query;
    }

    /**
     * Load relations for packing page.
     */
    protected function scopeForPackingPage(): DocumentFulfillment
    {
        return $this->load(['items' => function ($query) {
            $query->withStatuses([
                FulfillmentItemStatus::PICKED->value,
                FulfillmentItemStatus::PARTIALLY_PICKED->value
            ]);
        }, 'warehouse', 'comments' => function ($query) {
            $query->withUser();
        }]);
    }

    /**
     * Load relations for shipping page.
     */
    protected function scopeForShippingPage(): DocumentFulfillment
    {
        return $this->load(['document', 'warehouse', 'pack_units' => function ($query) {
            $query->with('items');
        }, 'comments' => function ($query) {
            $query->withUser();
        }]);
    }

    /**
     * Load relations for show page.
     */
    protected function scopeForShowPage(): DocumentFulfillment
    {
        return $this->load(['document', 'warehouse', 'timelines', 'items', 'pack_units' => function ($query) {
            $query->with('items');
        }, 'comments' => function ($query) {
            $query->withUser();
        }]);
    }

    /**
     * Load relations for print picklist page.
     */
    protected function scopeForPrintPicklist(): DocumentFulfillment
    {
        return $this->load([
            'items',
            'warehouse' => function ($query) {
                $query->select('id', 'description', 'name');
            },
            'document'
        ]);
    }

    /**
     * Load relations for print packing/shipping slip page.
     */
    protected function scopeForPrintPackingSlip(): DocumentFulfillment
    {
        return $this->load([
            'items' => function ($query) {
                $query->withStatuses([
                    FulfillmentItemStatus::PICKED->value,
                    FulfillmentItemStatus::PARTIALLY_PICKED->value
                ])->with(['pack_unit_items' => function ($q) {
                    $q->with('pack_units');
                }]);
            },
            'warehouse' => function ($query) {
                $query->select('id', 'description', 'name');
            },
            'document'
        ]);
    }

    /**
     * Adds search text to model query
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    private function textSearch(\Illuminate\Database\Eloquent\Builder $query)
    {
        if (request()->has('search')) {
            $searchText = trim(request()->search, '"');
            $query = $query->where('name', 'LIKE', '%' . $searchText . '%');
        }
        return $query;
    }

    /**
     * All line actions
     * @return Array
     */
    public function getLineActionsAttribute(): array
    {
        $view = [
            'title' => trans('warehouse::fulfillments.actions_labels.view'),
            'icon' => 'visibility',
            'url' => route('warehouse.fulfillment.show', ['company_id' => company_id(), 'fulfillment' => $this->id]),
            'permission' => 'read-warehouse-fulfillment',
        ];
        $cancel =  [
            'title' => trans('warehouse::fulfillments.actions_labels.cancel'),
            'icon' => 'close',
            'url' => route('warehouse.fulfillment.proceedToAction', ['company_id' => company_id(), 'fulfillment' => $this->id, 'status' => DocumentFulfillmentsStatus::CANCELED->value]),
            'permission' => 'delete-warehouse-fulfillment',
        ];

        $pendingActions = [
            // [
            //     'title' => trans('warehouse::fulfillments.actions_labels.details'),
            //     'icon' => 'info',
            //     'url' => '',
            //     'permission' => 'read-warehouse-fulfillment',
            // ],
            $view,
            [
                'title' => trans('warehouse::fulfillments.actions_labels.gen_picklist'),
                'icon' => 'list_alt',
                'url' => route('warehouse.fulfillment.showPending', ['company_id' => company_id(), 'fulfillment' => $this->id]),
                'permission' => 'create-warehouse-fulfillment',
            ],
            $cancel
        ];
        $readyToPickActions = [
            $view,
            [
                'title' => trans('warehouse::fulfillments.actions_labels.ready_to_pick'),
                'icon' => 'pan_tool',
                'url' => route('warehouse.fulfillment.showPicking', ['company_id' => company_id(), 'fulfillment' => $this->id]),
                'permission' => 'update-warehouse-fulfillment',
            ],
            $cancel
        ];
        $pickingActions = [
            $view,
            [
                'title' => trans('warehouse::fulfillments.actions_labels.print_picking_slips'),
                'icon' => 'print',
                'url' => route('warehouse.fulfillment.printPicklist', ['company_id' => company_id(), 'fulfillment' => $this->id]),
                'permission' => 'read-warehouse-fulfillment',
            ],
            [
                'title' => trans('warehouse::fulfillments.actions_labels.continue_picking'),
                'icon' => 'pan_tool',
                'url' => route('warehouse.fulfillment.showPicking', ['company_id' => company_id(), 'fulfillment' => $this->id]),
                'permission' => 'update-warehouse-fulfillment',
            ],
            $cancel
        ];
        $readyToPackActions = [
            $view,
            [
                'title' => trans('warehouse::fulfillments.actions_labels.start_packing'),
                'icon' => 'bento',
                'url' => route('warehouse.fulfillment.showPacking', ['company_id' => company_id(), 'fulfillment' => $this->id]),
                'permission' => 'update-warehouse-fulfillment',
            ],
            $cancel
        ];
        $packingActions = [
            $view,
            [
                'title' => trans('warehouse::fulfillments.actions_labels.continue_packing'),
                'icon' => 'widgets',
                'url' => route('warehouse.fulfillment.showPacking', ['company_id' => company_id(), 'fulfillment' => $this->id]),
                'permission' => 'update-warehouse-fulfillment',
            ],
            $cancel
        ];
        $readyToShipActions = [
            $view,
            [
                'title' => trans('warehouse::fulfillments.actions_labels.start_shipping'),
                'icon' => 'dynamic_feed',
                'url' => route('warehouse.fulfillment.showShipping', ['company_id' => company_id(), 'fulfillment' => $this->id]),
                'permission' => 'update-warehouse-fulfillment',
            ],
            $cancel
        ];
        $shippingActions = [
            $view,
            [
                'title' => trans('warehouse::fulfillments.actions_labels.print_packing_slips'),
                'icon' => 'print',
                'url' => route('warehouse.fulfillment.printPackingSlip', ['company_id' => company_id(), 'fulfillment' => $this->id]),
                'permission' => 'read-warehouse-fulfillment',
            ],
            [
                'title' => trans('warehouse::fulfillments.actions_labels.fulfilled'),
                'icon' => 'done_all',
                'url' => route('warehouse.fulfillment.proceedToAction', ['company_id' => company_id(), 'fulfillment' => $this->id, 'status' => DocumentFulfillmentsStatus::FULFILLED->value]),
                'permission' => 'update-warehouse-fulfillment',
            ],
            $cancel
        ];
        $fulfilledActions = [
            $view,
        ];
        $canceledActions = [
            $view,
        ];

        $actions = match ($this->status) {
            DocumentFulfillmentsStatus::PENDING->value => $pendingActions,
            DocumentFulfillmentsStatus::READY_PICKING->value => $readyToPickActions,
            DocumentFulfillmentsStatus::PICKING->value => $pickingActions,
            DocumentFulfillmentsStatus::READY_PACKING->value => $readyToPackActions,
            DocumentFulfillmentsStatus::PACKING->value => $packingActions,
            DocumentFulfillmentsStatus::READY_SHIPPING->value => $readyToShipActions,
            DocumentFulfillmentsStatus::SHIPPING->value => $shippingActions,
            DocumentFulfillmentsStatus::SHIPPING->value => $shippingActions,
            DocumentFulfillmentsStatus::FULFILLED->value => $fulfilledActions,
            DocumentFulfillmentsStatus::CANCELED->value => $canceledActions,
            default => []
        };

        return $actions;
    }

    public function documentable()
    {
        return $this->morphTo('document', 'document_type', 'document_id');
    }

    public function scopeSearchArabic($query, $searchTerm)
{
    return $query->where(function($q) use ($searchTerm) {
        $q->where('name', 'LIKE', '%' . $searchTerm . '%')
          ->orWhere('carrier', 'LIKE', '%' . $searchTerm . '%')
          ->orWhere('tracking_number', 'LIKE', '%' . $searchTerm . '%')
          ->orWhere('status', 'LIKE', '%' . $searchTerm . '%')
          ->orWhere('delivery_type', 'LIKE', '%' . $searchTerm . '%')
          ->orWhereExists(function($subquery) use ($searchTerm) {
              $subquery->select(\DB::raw(1))
                       ->from('inventory_warehouses')
                       ->whereColumn('inventory_warehouses.id', 'document_fulfillments.warehouse_id')
                       ->where(function($wq) use ($searchTerm) {
                           $wq->whereRaw('JSON_UNQUOTE(JSON_EXTRACT(inventory_warehouses.name, "$.\"ar-SA\"")) LIKE ?', ['%' . $searchTerm . '%'])
                              ->orWhereRaw('JSON_UNQUOTE(JSON_EXTRACT(inventory_warehouses.name, "$.\"en-GB\"")) LIKE ?', ['%' . $searchTerm . '%'])
                              ->orWhereRaw('JSON_UNQUOTE(JSON_EXTRACT(inventory_warehouses.name, "$.\"ko-KR\"")) LIKE ?', ['%' . $searchTerm . '%']);
                       });
          });
    });
}
}
