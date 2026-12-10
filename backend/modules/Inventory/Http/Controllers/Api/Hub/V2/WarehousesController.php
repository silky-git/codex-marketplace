<?php

namespace Modules\Inventory\Http\Controllers\Api\Hub\V2;

use App\Abstracts\Http\Controller;
use Illuminate\Http\JsonResponse;
use Modules\Inventory\Models\Warehouse;
use Modules\Inventory\Http\Requests\Warehouse as Request;
use Modules\Inventory\Jobs\Warehouses\CreateWarehouse;
use Modules\Inventory\Jobs\Warehouses\UpdateWarehouse;
use Modules\Inventory\Jobs\Warehouses\DeleteWarehouse;
use App\Http\Resources\WarehouseResource;
use Illuminate\Http\Request as BaseRequest;


class WarehousesController extends Controller
{
    public function index(): JsonResponse
    {
        $search = request('search');
        $query = Warehouse::withoutGlobalScopes()
        ->where('company_id', company_id())
        ->with(['sub_warehouses', 'parentWarehouse']);

        if ($search && !empty(trim($search))) {
            $lowerSearch = strtolower(trim($search, ' "\''));
            $query->where(function($q) use ($lowerSearch) {
                $q->whereRaw('LOWER(name) LIKE ?', ['%' . $lowerSearch . '%'])
                  ->orWhere('email', 'LIKE', '%' . $lowerSearch . '%')
                  ->orWhere('city', 'LIKE', '%' . $lowerSearch . '%');
            });
        }

        $limit = (int) request()->get('limit', setting('default.list_limit', '25'));
        $warehouses = $query->paginate($limit);

        return $this->successResponses(
            WarehouseResource::collection($warehouses)->response()->getData(true),
            'Warehouses retrieved successfully.'
        );
    }

    public function store(Request $request): JsonResponse
    {

            request()->merge([
            'company_id'   => company_id(),
            'enabled'      => 1,
            'created_from' => 'vendor:hub',
        ]);

        $request->validateResolved();

        $response = $this->ajaxDispatch(new CreateWarehouse($request));

        if ($response['success']) {
            $warehouse = $response['data'];
            $userIds = request()->get('users');

            if (!empty($userIds)) {
                $warehouse->users()->withoutGlobalScopes()->sync($userIds);
            }

            $warehouse = \Modules\Inventory\Models\Warehouse::withoutGlobalScopes()
                ->with('users')
                ->find($warehouse->id);

            return $this->successResponses(
                new WarehouseResource($warehouse),
                'Warehouse created successfully.',
                201
            );
        }

        return $this->errorResponses($response['message']);
    }

    public function show($id): JsonResponse
    {
        $warehouse = Warehouse::withoutGlobalScopes()->with(['sub_warehouses', 'parentWarehouse', 'items'])->find($id);

        if (!$warehouse) {
            return $this->notFoundResponse('Warehouse not found.');
        }

        return $this->successResponses(new WarehouseResource($warehouse), 'Success.');
    }

    public function update($id, BaseRequest $baseRequest): JsonResponse
    {
        $warehouse = Warehouse::withoutGlobalScopes()
            ->where('company_id', company_id())
            ->find($id);

        if (!$warehouse) {
            return $this->notFoundResponse('Warehouse not found.');
        }

        $request = Request::createFrom($baseRequest);
        $request->setContainer(app())->setMethod('PATCH');
        $request->warehouse = $warehouse;
        $request->validateResolved();

        $response = $this->ajaxDispatch(new UpdateWarehouse($warehouse, $request));

        if ($response['success']) {
            $warehouse = $response['data'];
            $warehouse->users()->withoutGlobalScopes()->sync($request->get('users', []));

            return $this->successResponses(
                new WarehouseResource($warehouse->load('users')),
                'Warehouse updated successfully.'
            );
        }

        return $this->errorResponses($response['message']);
    }

    public function destroy($id): JsonResponse
    {
        $warehouse = Warehouse::withoutGlobalScopes()
        ->where('company_id', company_id())
        ->find($id);

        if (!$warehouse) {
            return $this->notFoundResponse('Warehouse not found.');
        }

        if (setting('inventory.default_warehouse') == $id) {
            return $this->errorResponses('Cannot delete the default warehouse.');
        }

        $response = $this->ajaxDispatch(new DeleteWarehouse($warehouse));

        if ($response['success']) {
            return $this->successResponses(null, 'Warehouse deleted successfully.');
        }

        return $this->errorResponses($response['message']);
    }
}
