<?php

namespace Modules\Inventory\Http\Controllers\Api;

use App\Abstracts\Http\ApiController;
use App\Models\Common\Item;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Pagination\LengthAwarePaginator;
use Modules\Inventory\Http\Resources\ItemGroupResource;
use Modules\Inventory\Models\ItemGroup;
use Modules\Inventory\Http\Resources\ProductsResource;

class ItemGroupsController extends ApiController
{
    protected $perPage = 25;

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index(Request $request)
    {
   

        $itemGroups = ItemGroup::with([
            'category',
            'sideItems.item',
            'variant_values',
            'variant_values.variant',
            'variant_values.variantValue'
        ])
            ->select([
                'id',
                'name',
                'description',
                'enabled',
                'category_id'
            ])
            ->when(!empty($request->category_id), function ($query) use ($request) {
                // Filter by category ID
                return $query->where("category_id", $request->category_id);
            })->when(!empty($request->keyword), function ($q) use ($request) {
                // Filter by keyword in inventory
                return $q->where("name", "LIKE", "%{$request->keyword}%");
            })->get();

        // Continue with the rest of your logic
        $itemGroups = $itemGroups->map(function ($itemGroup) {
            $itemGroup['items'] = $itemGroup->items->map(function ($e) {
                return $e->item;
            });
            return $itemGroup;
        });

        // Convert the collection to a query builder instance
        $queryBuilder = $itemGroups->toBase();

        // Use the paginate method on the query builder
        $paginator = new LengthAwarePaginator(
            $queryBuilder->forPage($request->page, $this->perPage)->values(),
            $queryBuilder->count(),
            $this->perPage,
            $request->page,
            ['path' => url()->current()]
        );

        // If you want to preserve query parameters in the pagination links
        $paginator->appends(request()->except('page'));

        $resources = $paginator->map(function ($paginat) {
            if ($paginat instanceof Item) {
                return new ProductsResource($paginat);
            } elseif ($paginat instanceof ItemGroup) {
                return new ItemGroupResource($paginat);
            }
        });

        return $this->respond($resources, __("Successfully retrieved data!"));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Show the specified resource.
     *
     * @param int $id
     * @return Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return Response
     */
    public function destroy($id)
    {
        //
    }
}
