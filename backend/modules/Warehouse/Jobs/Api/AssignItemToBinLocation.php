<?php

namespace Modules\Warehouse\Jobs\Api;

use App\Abstracts\Job;
use App\Interfaces\Job\ShouldCreate;
use Illuminate\Support\Facades\DB;
use Modules\Warehouse\Models\BinLocationInventoryItems;
use Modules\Inventory\Models\Item;
use Modules\Warehouse\Models\BinLocation;

class AssignItemToBinLocation extends Job implements ShouldCreate
{

    public function handle(): array
    {
        $result = [
            'success' => false,
            'redirect' => "",
            'message' => ""
        ];

        DB::beginTransaction();

        try {
            $item = Item::where('barcode', $this->request->item_barcode)->first();
            $bin = BinLocation::where('code', $this->request->bin_location_barcode)->first();

            if (
                BinLocationInventoryItems::where([
                    'inventory_item_id' => $item->id,
                    'bin_location_id' =>  $bin->id
                ])->doesntExist()
            ) {
                BinLocationInventoryItems::create([
                    'company_id' => company_id(),
                    'inventory_item_id' => $item->id,
                    'bin_location_id' => $bin->id,
                    'quantity' => $item->item_quantity ?? '0',
                ]);
            }

            DB::commit();

            $result['success'] = true;
            $result['redirect'] = "";
            $result['message'] = "";

            return $result;
        } catch (\Throwable $th) {
            DB::rollback();

            $result['success'] = false;
            $result['redirect'] = "";
            $result['message'] = "";
            $result['error'] = $th;

            return $result;
        }
    }
}
