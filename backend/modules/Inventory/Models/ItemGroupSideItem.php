<?php

namespace Modules\Inventory\Models;

use App\Abstracts\Model;
use App\Models\Common\Item;
use App\Models\Setting\Category;
use Bkwld\Cloner\Cloneable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ItemGroupSideItem extends Model
{
    use HasFactory, Cloneable;

    protected $table = 'inventory_item_group_sideItems';

    protected $fillable = ['company_id', 'item_group_id', 'category_id', 'item_id', 'created_from', 'created_by'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}
