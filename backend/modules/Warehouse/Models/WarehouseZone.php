<?php

namespace Modules\Warehouse\Models;

use App\Abstracts\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class WarehouseZone extends Model
{
    use SoftDeletes;

    protected $table = 'warehouse_zones';

    protected $fillable = [
        'company_id',
        'warehouse_id',
        'name',
        'code',
        'description',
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
                'url' => route('warehouse.zones.show', $this->id),
                'permission' => 'read-warehouse-zones',
            ],
            [
                'title' => trans('general.edit'),
                'icon' => 'edit',
                'url' => route('warehouse.zones.edit', $this->id),
                'permission' => 'update-warehouse-zones',
            ],
            // [
            //     'title' => trans('general.duplicate'),
            //     'icon' => 'file_copy',
            //     'url' => route('warehouse.zones.duplicate', $this->id),
            //     'permission' => 'create-warehouse-zones',
            // ],
            [
                'type' => 'delete',
                'title' => trans_choice('warehouse::zones.name', 1),
                'icon' => 'delete',
                'route' => 'warehouse.zones.destroy',
                'permission' => 'delete-warehouse-zones',
                'model' => $this,
            ],
        ];

        return $actions;
    }

    public function scopeSearchArabic($query, $searchTerm)
    {
        return $query->where(function($q) use ($searchTerm) {
            $q->where('name', 'LIKE', '%' . $searchTerm . '%')
              ->orWhere('code', 'LIKE', '%' . $searchTerm . '%')
              ->orWhere('description', 'LIKE', '%' . $searchTerm . '%');
        });
    }

    protected function getSearchStringAttributes()
    {
        return [
            'name',
        ];
    }
}
