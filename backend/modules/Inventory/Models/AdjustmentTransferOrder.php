<?php

namespace Modules\Inventory\Models;

use App\Abstracts\Model;
use Bkwld\Cloner\Cloneable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AdjustmentTransferOrder extends Model
{
    use Cloneable, HasFactory;

    protected $table = 'adjustments_transfer_orders';

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['company_id', 'warehouse_id', 'business_name', 'type', 'class', 'quantity', 'destination', 'reason', 'date', 'created_from', 'created_by'];


    public function item()
    {
        return $this->belongsTo('App\Models\Common\Item')->withDefault(['name' => trans('general.na')]);
    }

    public function warehouse()
    {
        return $this->belongsTo('Modules\Inventory\Models\Warehouse', 'warehouse_id', 'id')->withDefault(['name' => trans('general.na')]);
    }
}
