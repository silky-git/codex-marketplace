<?php

namespace Modules\Warehouse\Observers;

use Illuminate\Support\Str;
use Modules\Warehouse\Models\BinLocation as Model;
use Modules\Warehouse\Traits\Barcode;

class BinLocationObserver
{
    use Barcode;

    private function closure(Model $item)
    {
        if (empty($item->code)) {
            $ref = Str::upper(Str::random(2)) . '-' . now()->format('m') . '-' . now()->format('d');
            $item->code = $ref;
        } else {
            $item->code = Str::upper($item->code);
        }
    }

    /**
     * Handle the BinLocation "creating" event.
     *
     * @param  \Modules\Warehouse\Models\BinLocation  $binLocation
     * @return void
     */
    public function creating(Model $binLocation)
    {
        $this->closure($binLocation);
    }

    /**
     * Handle the WarehouseShelve "created" event.
     *
     * @param  \Modules\Warehouse\Models\BinLocation  $binLocation
     * @return void
     */
    public function created(Model $binLocation)
    {
        $this->setBarcode($binLocation, $binLocation->code, 'bin-locations');
    }

    /**
     * Handle the BinLocation "updating" event.
     *
     * @param  \Modules\Warehouse\Models\BinLocation  $binLocation
     * @return void
     */
    public function updating(Model $binLocation)
    {
        $oldBarcode = $binLocation->code;

        $this->closure($binLocation);

        if ($oldBarcode != $binLocation->code) {
            $this->setBarcode($binLocation, $binLocation->code, 'bin-locations');
        }
    }

}
