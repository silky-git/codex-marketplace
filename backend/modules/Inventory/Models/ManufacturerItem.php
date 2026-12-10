<?php

namespace Modules\Inventory\Models;

use App\Abstracts\Model;
use Modules\CompositeItems\Models\CompositeItem;

class ManufacturerItem extends Model
{

    protected $table = 'inventory_manufacturer_items';

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['company_id', 'manufacturer_id', 'item_id', 'quantity'];

    public function manufacturer()
    {
        return $this->belongsTo('Modules\Inventory\Models\Manufacturer');
    }

    public function item()
    {
        return $this->belongsTo('App\Models\Common\Item');
    }

    public function compositeItem()
    {
        return $this->belongsTo(CompositeItem::class, 'item_id', 'item_id');
    }
}
