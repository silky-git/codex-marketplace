<?php

namespace Modules\Inventory\Jobs\Items;

use App\Abstracts\Job;
use App\Models\Common\Item;
use App\Models\Common\Company;
use App\Interfaces\Job\HasOwner;
use App\Interfaces\Job\HasSource;
use App\Interfaces\Job\ShouldCreate;
use Modules\Inventory\Traits\Barcode;
use Illuminate\Support\Facades\DB;
use Modules\Inventory\Jobs\Batches\UpdateBatch;
use Modules\Inventory\Jobs\Histories\CreateHistory;
use Modules\Inventory\Jobs\Items\CreateInventoryItem;

class UpdateItemBatch extends Job implements HasOwner, HasSource, ShouldCreate
{
    use Barcode;

    protected $batch;
    protected $request;

    public function __construct($batch, $request) {
        $this->batch = $batch;
        $this->request = $request;
    }

    public function handle(): Item
    {
        DB::transaction(function () {
            // check if request has batch_number if exists create
            if ($this->request->has('batch_number')) {
                $total_opening_stock = 0;
                $total_opening_stock_value = 0;
                foreach ($this->request->items as $item) {
                    $total_opening_stock += $item['opening_stock'];
                    $total_opening_stock_value += $item['opening_stock'];
                }
                $batchRequest['company_id'] = company_id();
                $batchRequest['number'] = $this->request['batch_number'];
                $batchRequest['sale_price'] = $this->request['sale_price'];
                $batchRequest['purchase_price'] = $this->request['purchase_price'];
                $batchRequest['total_opening_stock'] = $total_opening_stock;
                $batchRequest['total_opening_stock_value'] = $total_opening_stock_value;

                $batch = $this->dispatch(new UpdateBatch($this->batch, $batchRequest));
            }

            $user = user();

            if (empty($user)) {
                $company = Company::find($this->model->company_id);
                $user = $company->users()->first();
            }

            $this->model = Item::findOrFail($this->request['item_id']);

            foreach($this->model->inventory()->where('batch_id', $batch->id)->get() as $invenotry_item){
                $invenotry_item->delete();
            }

            foreach ($this->request->items as $item) {
                    if ($item['default_warehouse'] == 'true') {
                        $item['default_warehouse'] = 1;
                    } else if ($item['default_warehouse'] == 'false') {
                        $item['default_warehouse'] = 0;
                    }

                    $inventory_item_request = [
                        'company_id' => $this->model->company_id,
                        'item_id' => $this->model->id,
                        'opening_stock' => $item['opening_stock'],
                        'opening_stock_value' => $item['opening_stock'],
                        'reorder_level' => $item['reorder_level'],
                        'warehouse_id' => $item['warehouse_id'],
                        'vendor_id' => $item['vendor_id'],
                        'reorder_quantity' => $item['reorder_quantity'],
                        'bin_location_id' => $item['bin_location_id'],
                        'default_warehouse' => $item['default_warehouse'],
                        'sku' => $this->request->sku,
                        'unit' => $this->request->unit,
                        'returnable' => $this->request->returnable == 'true' ? 1 : 0,
                        'barcode' => $this->request->barcode,
                        'expire_date' => $this->request->expire_date,
                        'receive_date' => $this->request->receive_date,
                        'production_date' => $this->request->production_date,
                        'batch_id' => isset($batch) ? $batch->id : null,
                    ];

                    if ($this->model->created_from == 'salla::ui') {
                        $inventory_item_request['created_from'] =  'salla::ui';
                    }

                    $this->dispatch(new CreateInventoryItem($inventory_item_request));

                    $history_request = [
                        'company_id' => $this->model->company_id ?? company_id(),
                        'user_id' => $user->id,
                        'item_id' => $this->model->id,
                        'type_id' => $this->model->id,
                        'type_type' => get_class($this->model),
                        'warehouse_id' => $item['warehouse_id'],
                        'quantity' => $item['opening_stock'],
                    ];

                    $this->dispatch(new CreateHistory($history_request));
                }

                $this->setBarcode($this->model, $this->request->barcode);
            });
        return $this->model;
    }
}
