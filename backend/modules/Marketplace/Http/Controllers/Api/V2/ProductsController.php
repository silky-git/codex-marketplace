<?php

namespace Modules\Marketplace\Http\Controllers\Api\V2;

use App\Abstracts\Http\Controller;
use App\Models\Common\Company;
use App\Models\Common\Item;
use Illuminate\Http\Request;
use Modules\Marketplace\Http\Resources\Api\V2\CategoryResource;
use Modules\Marketplace\Http\Resources\Api\V2\ItemsResource;
use Modules\Marketplace\Http\Resources\Vendors\HomePageVendorResource;
use Modules\Marketplace\Models\MarketplaceCategory;

class ProductsController extends Controller
{

    public function index(Request $request)
    {
        $lat = (float) $request->current_lat ?? 0;
        $lng = (float) $request->current_lng ?? 0;

        if (isset($request->category_id)) {
            $category = MarketplaceCategory::find($request->category_id);
            $subCategoryIds = $category ? $category->children->pluck('id') : [];
        } else if (isset($request->sub_category_id)) {
            $subCategoryIds = (array) $request->sub_category_id;
        } else if ($request->has(key: 'only_polymer')) {
            $category = MarketplaceCategory::polymerCategory()->first();
            $subCategoryIds = $category ? $category->children->pluck('id') : [];
        } else {
            $subCategoryIds = null;
        }

        $products = Item::allCompanies()
            ->whereHas('company', function ($q) {
                $q->where('enabled', 1);
            })
            ->with(['marketplacaCategory', 'media' => function($query) {
                $query->withoutGlobalScopes();
            }])
            ->enabled()
            ->vendor()
            ->whereNull('items.deleted_at')
            ->leftJoin('inventory_items as ii', function ($join) {
                $join->on('ii.item_id', '=', 'items.id')
                    ->whereNull('ii.deleted_at');
            })
            ->leftJoin('inventory_warehouses as iw', function ($join) {
                $join->on('iw.id', '=', 'ii.warehouse_id')
                    ->whereNull('iw.deleted_at');
            })
            ->select('items.*')
            ->selectRaw("
        MIN(
            CASE
                WHEN iw.latitude IS NULL OR iw.longitude IS NULL THEN NULL
                ELSE (
                    6371 * acos(
                        cos(radians(?))
                        * cos(radians(iw.latitude))
                        * cos(radians(iw.longitude) - radians(?))
                        + sin(radians(?))
                        * sin(radians(iw.latitude))
                    )
                )
            END
        ) AS distance
    ", [$lat, $lng, $lat])

            // your existing filters
            ->when($subCategoryIds, function ($q) use ($subCategoryIds) {
                return $q->whereIn('items.marketplace_category_id', $subCategoryIds);
            })

            ->when($request->keyword, function ($q) use ($request) {
                $keyword = mb_strtolower($request->keyword, 'UTF-8');

                return $q->where(function ($subQuery) use ($keyword) {
                    $subQuery->whereRaw('LOWER(items.name) LIKE ?', ["%{$keyword}%"])
                        ->orWhereRaw('LOWER(items.sku) LIKE ?', ["%{$keyword}%"]);
                });
            })
            ->when($request->company_id, function ($q) use ($request) {
                return $q->whereIn('items.company_id', (array) $request->company_id);
            })
            ->when($request->price_from, function ($q) use ($request) {
                return $q->where('items.sale_price', '>=', $request->price_from);
            })
            ->when($request->price_to, function ($q) use ($request) {
                return $q->where('items.sale_price', '<=', $request->price_to);
            })

            ->when($request->has('is_raw_material'), function ($q) use ($request) {
                return $q->where('items.is_raw_material', $request->boolean('is_raw_material'));
            })

            ->when($request->has('is_featured'), function ($q) use ($request) {
                return $q->where('items.is_featured', $request->boolean('is_featured'));
            })
            // required because inventory_items can have multiple rows
            ->groupBy('items.id')

            // order: nearest first, NULL distance last
            ->orderBy('items.id', 'DESC')


            ->paginate(15);

        $data = ItemsResource::collection($products);

        return response()->json([
            "success" => true,
            "code" => 200,
            "message" => "success",
            'data' => [
                'products' => $data->response()->getData(true),
            ]
        ]);
    }


    public function show($id)
    {
        $product = Item::with(['media' => function($query) {
                $query->withoutGlobalScopes();
            }])
            ->allCompanies()
            ->enabled()
            ->vendor()
            ->findOrFail($id);

        $look_like = Item::with(['media' => function($query) {
                $query->withoutGlobalScopes();
            }])
            ->allCompanies()
            ->enabled()
            ->vendor()
            ->where('id', '!=', $product->id)
            ->where('marketplace_category_id', $product->marketplace_category_id)
            ->take(8)
            ->get();

        return response()->json([
            "success" => true,
            "code" => 200,
            "message" => "success",
            "data" => [
                'product'     => new ItemsResource($product),
                'look_like'   => ItemsResource::collection($look_like),
                'alternative' => ItemsResource::collection($product->alternative),
            ]
        ]);
    }
}
