<?php

namespace Modules\Warehouse\Observers;

use Modules\Warehouse\Models\WarehouseRack;
use Modules\Warehouse\Models\WarehouseShelve as Model;
use Modules\Warehouse\Traits\Barcode;

class WarehouseShelveObserver
{
    use Barcode;

    private function closure($model)
    {
        $code  = WarehouseRack::whereId($model->rack_id)->value('code') ?? 0;
        $code .= "-$model->bay";
        $code .= "-$model->level";
        $code .= "-$model->position";

        $count = $model::whereRaw("code RLIKE '^{$code}(-[0-9]+)?$'")
            ->where('id', '!=', $model->id)->count();
        /**
         * if other code exist that are the same
         * append the count to the code
         */
        $model->code = $count ? strtoupper("{$code}-{$count}") : strtoupper($code);
    }

    /**
     * Handle the WarehouseShelve "creating" event.
     *
     * @param  \Modules\Warehouse\Models\WarehouseShelve  $warehouseshelve
     * @return void
     */
    public function creating(Model $warehouseshelve)
    {
        $this->closure($warehouseshelve);
    }

    /**
     * Handle the WarehouseShelve "created" event.
     *
     * @param  \Modules\Warehouse\Models\WarehouseShelve  $warehouseshelve
     * @return void
     */
    public function created(Model $warehouseshelve)
    {
        $this->setBarcode($warehouseshelve, $warehouseshelve->code, 'shelves');

    }

    /**
     * Handle the WarehouseShelve "updating" event.
     *
     * @param  \Modules\Warehouse\Models\WarehouseShelve  $warehouseshelve
     * @return void
     */
    public function updating(Model $warehouseshelve)
    {
        $oldBarcode = $warehouseshelve->code;

        $this->closure($warehouseshelve);

        if ($oldBarcode != $warehouseshelve->code) {
            $this->setBarcode($warehouseshelve, $warehouseshelve->code, 'shelves');
        }
    }

}
