<?php

namespace Modules\Inventory\Http\Controllers\Api\Hub\V2;

use App\Abstracts\Http\Controller;
use App\Models\Common\Item;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request as BaseRequest;
use Modules\Inventory\Http\Requests\Item as Request;
use Modules\Inventory\Jobs\Items\CreateItem;
use Modules\Inventory\Jobs\Items\UpdateItem;
use Modules\Inventory\Jobs\Items\DeleteItem as InventoryDeleteItem;
use Illuminate\Support\Str;
use App\Http\Resources\ItemResource;
use Modules\Marketplace\Models\MarketplaceCategory;
use App\Models\Setting\Category;
use Modules\Inventory\Models\Warehouse;
use App\Models\Setting\Tax;
use Modules\Inventory\Models\Modifier;
use App\Http\Requests\Common\Import as ImportRequest;
use Modules\Inventory\Imports\Items\Items as Import;
use App\Traits\Documents;

class ItemsController extends Controller
{
    public function index(): JsonResponse
    {
        $search = request('search');

        $query = Item::with(['category', 'marketplacaCategory', 'inventoryAllCompanies', 'media']);

        if ($search && !empty(trim($search))) {
            $searchTerm = strtolower(trim($search, ' "\''));
            $query->searchArabic($searchTerm);
        }

        $limit = (int) request()->get('limit', setting('default.list_limit', '25'));
        $items = $query->paginate($limit);

        return $this->successResponses(
            ItemResource::collection($items)->response()->getData(true),
            'Items retrieved successfully.'
        );
    }

    public function store(Request $request): JsonResponse
{
    $originalNames = (array) $request->input('name', []);

    $items = $request->input('items', []);
    $warehouseIds = collect($items)->pluck('warehouse_id')->unique()->map(fn($id) => (int)$id)->toArray();
    $currentCompanyId = (int) company_id();

    $validWarehouseIds = \DB::table('inventory_warehouses')
        ->whereIn('id', $warehouseIds)
        ->where('company_id', $currentCompanyId)
        ->whereNull('deleted_at')
        ->pluck('id')
        ->toArray();

    if (count($warehouseIds) !== count($validWarehouseIds)) {
        return $this->errorResponses('Invalid Warehouse: One or more warehouses do not belong to your company.');
    }

    $request->merge([
        'type'         => 'product',
        'tax_ids'      => [],
        'enabled'      => 1,
        'created_from' => 'vendor:hub',
        'unit'         => $request->unit ?? 'each',
    ]);


    $response = $this->ajaxDispatch(new CreateItem($request));

    if ($response['success']) {
        $item = $response['data'];

        foreach ($originalNames as $locale => $value) {
            $item->setTranslation('name', $locale, $value);
        }
        $item->save();

        $item = $item->fresh();
        foreach ($items as $inventoryData) {
            \DB::table('inventory_items')->updateOrInsert(
                [
                    'item_id'      => $item->id,
                    'company_id'   => $currentCompanyId,
                    'warehouse_id' => (int) $inventoryData['warehouse_id'],
                ],
                [
                    'sku'                 => $item->sku,
                    'opening_stock'       => $inventoryData['opening_stock'] ?? 0,
                    'opening_stock_value' => $inventoryData['opening_stock'] ?? 0,
                    'reorder_level'       => $inventoryData['reorder_level'] ?? 0,
                    'default_warehouse'   => !empty($inventoryData['default_warehouse']) ? 1 : 0,
                    'created_at'          => now(),
                    'updated_at'          => now(),
                ]
            );
        }

        $item->load(['category', 'marketplacaCategory', 'inventoryAllCompanies']);
        return $this->successResponses(new ItemResource($item), 'Item created successfully.', 201);
    }

    return $this->errorResponses($response['message']);
}

    public function show($id): JsonResponse
    {
        $item = Item::with(['category', 'marketplacaCategory', 'inventoryAllCompanies', 'media'])->find($id);

        if (!$item) {
            return $this->notFoundResponse('Item not found.');
        }

        return $this->successResponses(new ItemResource($item), 'Item details retrieved.');
    }

    public function update($id, BaseRequest $request): JsonResponse
    {
        $originalNames = (array) $request->input('name', []);

        $item = Item::find($id);

        if (!$item) {
            return $this->notFoundResponse('Item not found.');
        }

        if ($request->filled('sku')) {
            $newSku = $request->sku;
            $companyId = company_id();

            if ($newSku !== $item->sku) {

                $skuExists = Item::where('company_id', $companyId)
                    ->where('sku', $newSku)
                    ->where('id', '<>', $id)
                    ->whereNull('deleted_at')
                    ->exists();

                $skuExistsInv = \DB::table('inventory_items')
                    ->where('sku', $newSku)
                    ->where('company_id', $companyId)
                    ->where('item_id', '<>', $id)
                    ->whereNull('deleted_at')
                    ->exists();

                if ($skuExists || $skuExistsInv) {
                    return $this->errorResponses('The SKU has already been taken.');
                }
            }
        }

        $request->merge([
            'type'    => 'product',
            'tax_ids' => $request->tax_ids ?? [],
        ]);

        $response = $this->ajaxDispatch(new UpdateItem($item, $request));

        if ($response['success']) {

            foreach ($originalNames as $locale => $value) {
                $item->setTranslation('name', $locale, $value);
            }
            $item->save();
            if (!$request->has('picture')) {
                $pictureMedia = $item->getMedia('picture');
                foreach ($pictureMedia as $p) {
                    $p->delete();
                }
            }
            if (!$request->has('images') || empty($request->input('images'))) {
                $galleryMedia = $item->getMedia('images');
                foreach ($galleryMedia as $g) {
                    $g->delete();
                }
            } else {
                $requestImages = (array) $request->input('images');
                $currentGallery = $item->getMedia('images');

                foreach ($currentGallery as $media) {
                    $url = $media->full_url ?? $media->url;
                    $fileName = basename($url);
                    $keepThisFile = false;

                    foreach ($requestImages as $img) {
                        if (!is_string($img)) {
                            $keepThisFile = true;
                            break;
                        }
                        if (is_string($img) && str_contains($img, $fileName)) {
                            $keepThisFile = true;
                            break;
                        }
                    }
                    if (!$keepThisFile) {
                        $media->delete();
                    }
                }
            }

            $item->unsetRelation('media');
            $item = $item->fresh()->load('media');

            $item = $item->fresh();

            $warehouseIdsInRequest = collect($request->input('items', []))->pluck('warehouse_id')->toArray();
                \DB::table('inventory_items')
                    ->where('item_id', $id)
                    ->where('company_id', company_id())
                    ->whereNotIn('warehouse_id', $warehouseIdsInRequest)
                    ->delete();

            foreach ($request->input('items', []) as $inventoryData) {
                \DB::table('inventory_items')->updateOrInsert(
                    [
                        'item_id'      => $id,
                        'company_id'   => company_id(),
                        'warehouse_id' => (int) $inventoryData['warehouse_id'],
                    ],
                    [
                        'sku'                 => $request->sku ?? $item->sku,
                        'opening_stock'       => $inventoryData['opening_stock'] ?? 0,
                        'opening_stock_value' => $inventoryData['opening_stock'] ?? 0,
                        'reorder_level'       => $inventoryData['reorder_level'] ?? 0,
                        'default_warehouse'   => !empty($inventoryData['default_warehouse']) ? 1 : 0,
                        'updated_at'          => now(),
                    ]
                );
            }

            $updatedItem = $response['data']->refresh()->load(['category', 'marketplacaCategory', 'inventoryAllCompanies']);
            return $this->successResponses(new ItemResource($updatedItem), 'Item updated successfully.');
        }

        return $this->errorResponses($response['message']);
    }

    public function destroy($id): JsonResponse
    {
        $item = Item::find($id);

        if (!$item) {
            return $this->notFoundResponse('Item not found.');
        }

        $response = $this->ajaxDispatch(new InventoryDeleteItem($item));

        if ($response['success']) {
            return $this->successResponses(null, 'Item deleted successfully.');
        }

        return $this->errorResponses($response['message']);
    }

    public function creationData(): JsonResponse
    {
        $companyId = company_id();

        $categories = MarketplaceCategory::parent()
            ->get()
            ->map(function ($item) {
                return [
                'id' => $item->id,
                'name' => $item->getTranslation('name', 'en-GB'),
                'name_ar' => $item->getTranslation('name', 'ar-SA'),
            ];
        });

        $subCategories = MarketplaceCategory::whereNotNull('marketplace_category_id')->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'name' => $item->getTranslation('name', 'en-GB'),
                    'name_ar' => $item->getTranslation('name', 'ar-SA'),
                    'marketplace_category_id' => $item->marketplace_category_id,
                ];
            });

        $internalCategories = Category::where('company_id', $companyId)
            ->where('enabled', 1)
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'name' => $item->getTranslation('name', 'en-GB') ?? $item->name,
                    'name_ar' => $item->getTranslation('name', 'ar-SA') ?? '',
                ];
            });

        $warehouses = Warehouse::where('company_id', $companyId)
            ->where('enabled', 1)
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'name' => $item->getTranslation('name', 'en-GB') ?? $item->name,
                    'name_ar' => $item->getTranslation('name', 'ar-SA') ?? '',
                ];
            });

        $taxes = Tax::where('company_id', $companyId)
            ->where('enabled', 1)
            ->get(['id', 'name', 'rate']);

        $modifiers = Modifier::where('company_id', $companyId)
            ->where('enabled', 1)
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'name' => $item->getTranslation('name', 'en-GB') ?? $item->name,
                    'name_ar' => $item->getTranslation('name', 'ar-SA') ?? '',
                    'price' => $item->price
                ];
            });

        return response()->json([
            'success' => true,
            'data' => [
                'marketplace_categories' => $categories,
                'marketplace_categories_sub_categories' => $subCategories,
                'internal_categories' => $internalCategories,
                'warehouses' => $warehouses,
                'taxes' => $taxes,
                'modifiers' => $modifiers,
            ]
        ]);
    }

    public function import(ImportRequest $request): JsonResponse
    {
        $response = $this->importExcel(new Import, $request, trans_choice('general.items', 2));

        if ($response['success']) {
            return $this->successResponses(
                null,
                $response['message'] ?? 'Items imported successfully.'
            );
        }

        return $this->errorResponses(
            $response['message'] ?? 'Import failed.',
            422
        );
    }
}
