<?php

namespace Modules\Warehouse\Models;

use App\Abstracts\Model;
use App\Traits\Media;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Inventory\Models\Item;
use Modules\Warehouse\Observers\BinLocationObserver;

class BinLocation extends Model
{
    use SoftDeletes, Media;

    protected $table = 'bin_locations';

    protected $fillable = [
        'company_id',
        'warehouse_id',
        'shelve_id',
        'code',
        'is_active',
        'length',
        'width',
        'height',
        'created_by',
        'created_from',
    ];


    /**
     * The "booted" method of the model.
     *
     * @return void
     */
    protected static function booted()
    {
        self::observe(BinLocationObserver::class);
    }

    /**
     * Warehouse relation.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function warehouse(): BelongsTo
    {
        return $this->belongsTo('Modules\Inventory\Models\Warehouse');
    }

    /**
     * Shelve relation.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function shelve(): BelongsTo
    {
        return $this->belongsTo(WarehouseShelve::class, 'shelve_id');
    }

    /**
     * Items relation.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function items(): BelongsToMany
    {
        return $this->belongsToMany(Item::class,BinLocationInventoryItems::class,'bin_location_id','inventory_item_id');
    }


    public function getLineActionsAttribute()
    {
        $actions = [
            [
                'title' => trans('general.show'),
                'icon' => 'visibility',
                'url' => route('warehouse.bin-locations.show', $this->id),
                'permission' => 'read-warehouse-bin-location',
            ],
            [
                'title' => trans('general.edit'),
                'icon' => 'edit',
                'url' => route('warehouse.bin-locations.edit', $this->id),
                'permission' => 'update-warehouse-bin-location',
            ],
            [
                'title' => trans('warehouse::general.print_barcode'),
                'icon' => 'qr_code',
                'url' => route('warehouse.bin-locations.print-barcode', $this->id),
                'permission' => 'read-warehouse-bin-location',
            ],
            [
                'type' => 'delete',
                'title' => trans_choice('warehouse::general.bin_locations', 1),
                'icon' => 'delete',
                'route' => 'warehouse.bin-locations.destroy',
                'permission' => 'delete-warehouse-bin-location',
                'model' => $this,
            ],
        ];

        return $actions;
    }

    public function scopeSearchArabic($query, $searchTerm)
    {
        return $query->where(function($q) use ($searchTerm) {
            $q->where('code', 'LIKE', '%' . $searchTerm . '%')
            ->orWhereHas('warehouse', function($warehouseQuery) use ($searchTerm) {
                $warehouseQuery->where('name', 'LIKE', '%' . $searchTerm . '%');
            })
            ->orWhereHas('shelve', function($shelveQuery) use ($searchTerm) {
                $shelveQuery->where('code', 'LIKE', '%' . $searchTerm . '%');
            });
        });
    }

    protected function getSearchStringAttributes()
    {
        return [
            'code',
        ];
}
}
