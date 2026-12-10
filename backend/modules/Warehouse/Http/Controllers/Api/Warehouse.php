<?php

namespace Modules\Warehouse\Http\Controllers\Api;

use App\Abstracts\Http\ApiController;
use Modules\Inventory\Models\Warehouse as ModelsWarehouse;
use Modules\Warehouse\Traits\MobileApiResponse;

class Warehouse extends ApiController
{
    use MobileApiResponse;

    # Get all warehouses
    public function index()
    {
        $warehouses = ModelsWarehouse::where([
            'company_id' => company_id(),
            'enabled' => true
        ])->collect();

        return $this->JsonResponse(
            $state = true,
            $message = $this->translationsViaReqKey('warehouse::api.data_fetched'),
            $code = 200,
            $data = ['warehouses' => $warehouses]
        );
    }
}
