<?php

namespace Modules\Warehouse\Models;

use App\Abstracts\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BinLocationInventoryItems extends Model
{
    use HasFactory;

    protected $table = 'bin_location_inventory_items';

    protected $fillable = [
        'company_id',
        'inventory_item_id',
        'bin_location_id',
        'quantity',
    ];

    /**
     * Get the bin that owns the BinLocationInventoryItems
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function bin()
    {
        return $this->belongsTo(BinLocation::class, 'bin_location_id', 'id');
    }

    /**
     * Scope a query to only bins.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return void
     */
    public function scopeBins($query)
    {
        $query->with('bin', function ($q) {
            $q->select(
                'id',
                'company_id',
                'warehouse_id',
                'shelve_id',
                'code',
            );
        });
    }
}
