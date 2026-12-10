<?php

namespace Modules\Inventory\Models;

use App\Abstracts\Model;
use App\Traits\Media;
use App\Traits\Modules;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class InventoryItemBatch extends Model
{
    use HasFactory, Modules , Media;

    protected $table = 'inventory_item_batches';

    protected $fillable = [
        'company_id',
        'number',
        'sale_price',
        'purchase_price',
        'total_opening_stock',
        'total_opening_stock_value',
        'created_by',
        'created_from',
    ];

    public function inventoryItems()
    {
        return $this->hasMany('Modules\Inventory\Models\Item', 'batch_id', 'id');
    }
}
