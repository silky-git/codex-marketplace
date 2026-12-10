<?php

namespace Modules\Warehouse\Models;

use App\Abstracts\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class WarehouseRack extends Model
{
    use SoftDeletes;

    protected $table = 'warehouse_racks';

    protected $fillable = [
        'company_id',
        'warehouse_id',
        'zone_id',
        'code',
        'status',
        'lenght',
        'width',
        'height',
    ];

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
    public function shelves(): HasMany
    {
        return $this->hasMany(WarehouseShelve::class,'zone_id');
    }

    public static function findById($id)
    {
        return self::where(['company_id' => company_id(), 'id' => $id])->firstOrFail();
    }

    public function getLineActionsAttribute()
    {
        $actions = [
            [
                'title' => trans('general.show'),
                'icon' => 'visibility',
                'url' => route('warehouse.racks.show', $this->id),
                'permission' => 'read-warehouse-racks',
            ],
            [
                'title' => trans('general.edit'),
                'icon' => 'edit',
                'url' => route('warehouse.racks.edit', $this->id),
                'permission' => 'update-warehouse-racks',
            ],
            [
                'type' => 'delete',
                'title' => trans_choice('warehouse::racks.name', 1),
                'icon' => 'delete',
                'route' => 'warehouse.racks.destroy',
                'permission' => 'delete-warehouse-racks',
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
              ->orWhereHas('zone', function($zoneQuery) use ($searchTerm) {
                  $zoneQuery->where('name', 'LIKE', '%' . $searchTerm . '%');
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
