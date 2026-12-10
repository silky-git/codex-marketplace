<?php

namespace Modules\Warehouse\Jobs\BinLocationInventoryItems;

use App\Abstracts\Job;
use App\Interfaces\Job\ShouldCreate;
use Illuminate\Support\Facades\DB;
use Modules\Warehouse\Models\BinLocationInventoryItems;

class UpdateBinLocationInventoryItems extends Job implements ShouldCreate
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
            $active_bins = [];
            foreach ($this->request->items as $item) {
                if (isset($item['binlocation_ids']) && !is_null($item['binlocation_ids'])) {
                    foreach ($item['binlocation_ids'] as $binLocation) {
                        if (BinLocationInventoryItems::where('company_id', company_id())
                            ->where('inventory_item_id', $this->request->inventory_item_id)
                            ->where('bin_location_id', (int) $binLocation)->doesntExist()
                        ) {
                            $bin = BinLocationInventoryItems::create([
                                'company_id' => company_id(),
                                'inventory_item_id' => $this->request->inventory_item_id,
                                'bin_location_id' => $binLocation,
                                'quantity' => $item['item_quantity'] ?? '0',
                            ]);

                            array_push($active_bins, $bin->id);
                        } else {
                            $bin = BinLocationInventoryItems::where('company_id', company_id())
                                ->where('inventory_item_id', $this->request->inventory_item_id)
                                ->where('bin_location_id', $binLocation)->first();

                            array_push($active_bins, $bin->id);
                        }
                    };
                }
            }

            if (count($active_bins) > 0) {
                BinLocationInventoryItems::where('company_id', company_id())
                    ->where('inventory_item_id', $this->request->inventory_item_id)
                    ->whereNotIn('id', $active_bins)
                    ->forceDelete();
            } else {
                BinLocationInventoryItems::where('company_id', company_id())
                    ->where('inventory_item_id', $this->request->inventory_item_id)
                    ->forceDelete();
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
