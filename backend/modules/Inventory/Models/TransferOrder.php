<?php

namespace Modules\Inventory\Models;

use App\Abstracts\Model;
use Bkwld\Cloner\Cloneable;
use Modules\Inventory\Database\Factories\TransferOrder as TransferOrderFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TransferOrder extends Model
{
    use Cloneable, HasFactory;

    protected $table = 'inventory_transfer_orders';

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = [
        'company_id', 'date', 'transfer_order', 'transfer_order_number',
        'reason', 'source_warehouse_id', 'destination_warehouse_id', 'status', 'created_from', 'created_by',
        'source_bin_location', 'destination_bin_location'
    ];

    protected $appends = ['document_number', 'type', 'contact_name', 'contact_phone', 'contact_email', 'contact_city', 'contact_state', 'contact_country'];

    public $cloneable_relations = ['items'];

    public function item()
    {
        return $this->belongsTo('App\Models\Common\Item')->withDefault(['name' => trans('general.na')]);
    }

    public function source_warehouse()
    {
        return $this->belongsTo('Modules\Inventory\Models\Warehouse', 'source_warehouse_id', 'id')->withDefault(['name' => trans('general.na')]);
    }

    public function destination_warehouse()
    {
        return $this->belongsTo('Modules\Inventory\Models\Warehouse', 'destination_warehouse_id', 'id')->withDefault(['name' => trans('general.na')]);
    }

    public function transfer_order_items()
    {
        return $this->hasMany('Modules\Inventory\Models\TransferOrderItem');
    }

    public function histories()
    {
        return $this->hasMany('Modules\Inventory\Models\TransferOrderHistory');
    }

    public function getReadyAttribute()
    {
        return $this->histories->where('status', 'ready')->first();
    }

    public function getInTransferAttribute()
    {
        return $this->histories->where('status', 'in_transfer')->first();
    }

    public function getTransferredAttribute()
    {
        return $this->histories->where('status', 'transferred')->first();
    }

    public function getItemQuantityAttribute()
    {
        if (empty($this->item_id)) {
            return 0;
        }

        return \Modules\Inventory\Models\Item::where('warehouse_id', $this->source_warehouse_id)
            ->where('item_id', $this->item_id)
            ->value('opening_stock');
    }

    public function getStatusLabelAttribute(): string
    {
        switch ($this->status) {
            case 'draft':
                return 'bg-schemeSecondary-yellow text-white';
            case 'ready':
                return 'bg-schemePrimary-green text-white';
            case 'in_transfer':
                return 'bg-schemeTertiary-purple text-white';
            case 'transferred':
                return 'bg-schemePrimary-blue text-white';
            case 'cancelled':
                return 'bg-black text-white';
            case 'fulfilled':
                return 'bg-schemeSecondary-purple text-white';
            default:
                return 'bg-gray-100 text-white';
        }
    }

    /**
     * Get the line actions.
     *
     * @return array
     */
    public function getLineActionsAttribute()
    {
        $actions = [];

        $actions[] = [
            'title' => trans('general.show'),
            'icon' => 'visibility',
            'url' => route('inventory.transfer-orders.show', $this->id),
            'permission' => 'read-inventory-transfer-orders',
        ];

        $actions[] = [
            'title' => trans('general.edit'),
            'icon' => 'edit',
            'url' => route('inventory.transfer-orders.edit', $this->id),
            'permission' => 'update-inventory-transfer-orders',
        ];

        $actions[] = [
            'title' => trans('general.print'),
            'icon' => 'print',
            'url' => route('inventory.transfer-orders.print', $this->id),
            'permission' => 'update-inventory-transfer-orders',
        ];

        $actions[] = [
            'title' => trans('general.download_pdf'),
            'icon' => 'download',
            'url' => route('inventory.adjustments.download', $this->id),
            'permission' => 'update-inventory-adjustments',
        ];

        if (($this->status != 'cancelled')) {
            $actions[] = [
                'title' => trans('general.cancel'),
                'icon' => 'cancel',
                'url' => route('inventory.transfer-orders.cancelled', $this->id),
                'permission' => 'update-inventory-transfer-orders',
            ];
        };

        $actions[] = [
            'type' => 'delete',
            'title' => trans_choice('inventory::general.transfer_orders', 1),
            'icon' => 'delete',
            'route' => 'inventory.transfer-orders.destroy',
            'permission' => 'delete-inventory-transfer-orders',
            'model' => $this,
        ];

        return $actions;
    }

    /**
     * Create a new factory instance for the model.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    protected static function newFactory()
    {
        return TransferOrderFactory::new();
    }

    public function items()
    {
        return $this->hasMany('Modules\Inventory\Models\TransferOrderItem');
    }

    public function getDocumentNumberAttribute()
    {
        return $this->transfer_order_number;
    }

    public function getTypeAttribute()
    {
        return 'Transfer-Order';
    }

    public function getContactNameAttribute()
    {
        return $this->destination_warehouse?->name;
    }

    public function getContactEmailAttribute()
    {
        return $this->destination_warehouse?->email;
    }

    public function getContactPhoneAttribute()
    {
        return $this->destination_warehouse?->phone;
    }

    public function getContactCityAttribute()
    {
        return $this->destination_warehouse?->city;
    }

    public function getContactStateAttribute()
    {
        return $this->destination_warehouse?->state;
    }

    public function getContactCountryAttribute()
    {
        return $this->destination_warehouse?->country;
    }

    public function contact()
    {
        return $this->destination_warehouse();
    }

}
