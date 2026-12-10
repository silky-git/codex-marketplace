<?php

namespace Modules\Inventory\Jobs\Manufacturers;

use App\Abstracts\Job;
use Illuminate\Support\Facades\DB;
use Modules\Inventory\Jobs\Histories\CreateHistory;
use Modules\Inventory\Models\Manufacturer;
use Modules\Inventory\Models\ManufacturerItem;

class CreateManufacturer extends Job
{
    protected $request;

    /**
     * Create a new job instance.
     *
     * @param  $request
     */
    public function __construct($request)
    {
        $this->request = $this->getRequestInstance($request);
    }

    /**
     * Execute the job.
     *
     * @return Manufacturer
     */
    public function handle()
    {
        \DB::transaction(function () {
            $request = $this->request->all();
            $manufacturerRequest = $this->prepareManufacturerRequest($request);
            $manufacturer = Manufacturer::create($manufacturerRequest);
            if (isset($request['item_id'])) {
                $manufacturerItemRequest['company_id'] = $manufacturer->company_id;
                $manufacturerItemRequest['manufacturer_id'] = $manufacturer->id;
                $manufacturerItemRequest['quantity'] = $request['quantity'];
                $manufacturerItemRequest['item_id'] = $request['item_id'];
                $manufacturerItem = ManufacturerItem::create($manufacturerItemRequest);
                if (isset($manufacturerItem) && $manufacturerItem->compositeItem->track_inventory == "1") {
                    $this->dispatch(new UpdateManufacturerStock($manufacturerItem));
                }
            }
            return $manufacturer;
        });
    }

    public function prepareManufacturerRequest($request)
    {
        $manufacturerRequest['company_id'] = isset($request['company_id']) ? $request['company_id'] : company_id();
        $manufacturerRequest['enabled'] = isset($request['enabled']) ? $request['enabled'] : '1';
        $manufacturerRequest['name'] = $request['name'];
        $manufacturerRequest['description'] = $request['description'];
        return $manufacturerRequest;
    }
}
