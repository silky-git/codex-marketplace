<?php

namespace Modules\Inventory\Models;

use App\Abstracts\Model;
use Bkwld\Cloner\Cloneable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Translatable\HasTranslations;
use App\Models\Common\Item;

use function PHPUnit\Framework\isNull;

class Bundle extends Model
{
    use Cloneable, HasFactory;

    protected $table = 'bundles';

    protected $fillable = [
        'company_id',
        'name',
        'description',
        'price',
    ];

    public $guarded = ['id'];
    public $appends = ['has_stock'];

    public function items()
    {
        return $this->belongsToMany(Item::class, 'bundle_items', 'bundle_id', 'item_id')->where('bundle_items.deleted_at', null);
    }

    public function getHasStockAttribute()
    {
        foreach($this->items as $item){
            if($item->warehouseInventoryItem() && $item->warehouseInventoryItem()->opening_stock <= 0 ){
                return "false";
            }
        }
        return "true";
    }

    public function bundleItems()
    {
        return $this->hasMany(BundleItem::class);
    }
    
}
