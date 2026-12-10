<?php

/*
* Warehouse managment API
*/


namespace Modules\Inventory\Http\Controllers\Api;

use App\Abstracts\Http\ApiController;
use Modules\Inventory\Models\Warehouse;
use Modules\Inventory\Http\Resources\WarehouseResource;

class WarehouseController extends ApiController
{
    public function __construct()
    {
        $this->middleware('subscription:warehouses')->only('store');
    }
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        $warehouses = Warehouse::enabled()->get();

        return $this->respond(WarehouseResource::collection($warehouses)->resource, __("Successfully retrieved data!"));
    }

}
