<?php

namespace Modules\Warehouse\Models;

use App\Abstracts\Model;
use App\Traits\Media;
use App\Traits\Tailwind;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Inventory\Models\Warehouse;
use Modules\Warehouse\Observers\WarehouseShelveObserver;

class WarehouseShelve extends Model
{
    use SoftDeletes, Media, Tailwind;

    protected $table = 'warehouse_shelves';

    protected $fillable = [
        'company_id',
        'warehouse_id',
        'zone_id',
        'rack_id',
        'code',
        'lenght',
        'width',
        'height',
        'status',
        'bay',
        'color',
        'level',
        'position',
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
        self::observe(WarehouseShelveObserver::class);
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
     * Warehouse relation.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function zone(): BelongsTo
    {
        return $this->belongsTo(WarehouseZone::class);
    }

    /**
     * Warehouse relation.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function rack(): BelongsTo
    {
        return $this->belongsTo(WarehouseRack::class);
    }

    public static function findById($id)
    {
        return self::where(['company_id' => company_id(), 'id' => $id])->firstOrFail();
    }

    /**
     * Get the hex code of the color.
     */
    public function getColorHexCodeAttribute(): string
    {
        return $this->getHexCodeOfTailwindClass($this->color);
    }

    public function getLineActionsAttribute()
    {
        $actions = [
            [
                'title' => trans('general.show'),
                'icon' => 'visibility',
                'url' => route('warehouse.shelves.show', $this->id),
                'permission' => 'read-warehouse-shelves',
            ],
            [
                'title' => trans('general.edit'),
                'icon' => 'edit',
                'url' => route('warehouse.shelves.edit', $this->id),
                'permission' => 'update-warehouse-shelves',
            ],
            [
                'title' => trans('warehouse::general.print_barcode'),
                'icon' => 'qr_code',
                'url' => route('warehouse.shelves.print-barcode', $this->id),
                'permission' => 'read-warehouse-shelves',
            ],
            [
                'type' => 'delete',
                'title' => trans_choice('warehouse::general.shelves', 1),
                'icon' => 'delete',
                'route' => 'warehouse.shelves.destroy',
                'permission' => 'delete-warehouse-shelves',
                'model' => $this,
            ],
        ];

        return $actions;
    }

    public function scopeSearchArabic($query, $searchTerm)
{
    return $query->where(function($q) use ($searchTerm) {
        $q->where('code', 'LIKE', '%' . $searchTerm . '%')
          ->orWhere('bay', 'LIKE', '%' . $searchTerm . '%')
          ->orWhere('level', 'LIKE', '%' . $searchTerm . '%')
          ->orWhere('position', 'LIKE', '%' . $searchTerm . '%');
    });
}

protected function getSearchStringAttributes()
{
    return [
        'code',
    ];
}
}
