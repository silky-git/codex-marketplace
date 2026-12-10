<?php

namespace Modules\Inventory\Models;

use App\Abstracts\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class InventoryItemExpiredNotification extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'inventory_item_id',
        'expired_date'
    ];

    public function inventory_item()
    {
        return $this->belongsTo(Item::class,'inventory_item_id','id');
    }
}
