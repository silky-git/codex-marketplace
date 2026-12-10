<?php

namespace App\Http\Controllers\Kpi;

use Illuminate\Http\Request;
use App\Abstracts\Http\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Common\Item as Model;



class ItemsController extends Controller
{

    private $topCategory = null;

    private $category = null;


    public function __construct(Request $request)
    {
        // Get the category and sub category
        $this->topCategory = $request->has('topCategory') ? $request->topCategory : null;

        // Get the category and sub category
        $this->category = $request->has('category') ? $request->category : null;
    }

    private function filter($query, $company_column = null, $date_column = null)
    {
        $query
        // main category filter
        ->when(!empty($this->topCategory), function ($query) use ($company_column) {
            return $query->join("settings as s", "s.company_id", "=", $company_column)
                ->where("s.key", "company.main_company_category")
                ->where("s.value", $this->topCategory);
        })
        // sub category filter
        ->when(!empty($this->category), function ($query) use ($company_column){
            return $query->join("settings", "settings.company_id", "=", $company_column)
                ->where("settings.key", "company.company_category")
                ->where("settings.value", $this->category);
        });

        return $query;
    }

    public function tenant_details(Request $request)
    {
        $operator_company = $this->operator_company();

        $tenants =   DB::table("companies")
            ->select(
                DB::raw('(SELECT value FROM settings WHERE settings.key = "company.name" AND settings.company_id = companies.id) as company_name'),
                "companies.id as tenant_id",
                DB::raw("COALESCE(COUNT(items.id), 0) as total_items"),
            )
            ->leftJoin("items", "items.company_id", "=", "companies.id")
            ->where("items.deleted_at", null)
            ->where("items.type", "=", "product")
            ->whereIn("companies.id", $operator_company)
            ->where("companies.enabled", 1)
            ->where("companies.is_approved", 1)
            ->groupBy( "companies.id");
            // ->paginate(25);

        $tenants = $this->filter($tenants, "companies.id")->paginate(25);

        return response()->json([
            'status' => true,
            'success' => true,
            'error' => false,
            'message' => 'Tenants data',
            'data' => $tenants
        ]);
    }


    public function items(Request $request)
    {

        $operator_company = $this->operator_company();

        $tenant_id = $request->tenant_id;

        $this->__validate($request, $operator_company);

        $items =  DB::table('items')
            ->select(
                DB::raw('(SELECT value FROM settings WHERE settings.key = "company.name" AND settings.company_id = items.company_id) as company_name'),
                "items.company_id",
                "items.id",
                "items.name",
                "items.enabled",
                "items.is_featured",
                "items.sale_price",
                "items.purchase_price",
                "invi.sku",
                "invi.barcode",
                "invi.warehouse_id",
                "wh.name as warehouse_name",
                DB::raw("COALESCE(SUM(invi.opening_stock), 0) as opening_stock"),
                DB::raw("COALESCE(inv_doc_item.sold_quantity, 0) as sold_quantity"),
            )
            ->leftJoin("inventory_items as invi", "items.id", "=", "invi.item_id")
            ->leftJoin("inventory_warehouses as wh", "wh.id", "=", "invi.warehouse_id")
            ->leftJoinSub('select SUM(inv_doc_item.quantity) as sold_quantity, inv_doc_item.item_id, inv_doc_item.warehouse_id from inventory_document_items as inv_doc_item where inv_doc_item.type in ("invoice", "pos-order") group by inv_doc_item.item_id, inv_doc_item.warehouse_id', 'inv_doc_item', function ($join) {
                $join->on('inv_doc_item.item_id', '=', 'items.id')
                    ->on('inv_doc_item.warehouse_id', '=', 'invi.warehouse_id');
            })
            ->where("items.company_id", $tenant_id)
            ->where("items.deleted_at", null)
            ->where("invi.deleted_at", null)
            ->where("items.type", "=", "product")
            ->groupBy("items.id", "invi.warehouse_id",)
            // ->having(DB::raw("COALESCE(SUM(inv_doc_item.quantity), 0)"), ">", 0) // to get only sold items
            ->orderBy("items.id", "desc")
            ->paginate(25);

        $items->each(function ($item) {
            $name = json_decode($item->warehouse_name, true);
            // $item->warehouse_name =  $name[app()->getLocale()] ?? current(array_filter($name));

                $name = $item->name;

                if(is_json($item->name)){
                    if(is_array( $name = json_decode($item->name, true))){
                        $name = $name['en-GB'] ?? array_values($name)[0];
                    }
                }

                $item->name = $name;

                $item->is_featured = (bool) $item->is_featured;
        });

        return response()->json([
            'status' => true,
            'success' => true,
            'error' => false,
            'message' => 'Items data',
            'data' => $items
        ]);
    }


    public function __validate(Request $request, $operator_company = [])
    {
        $tenant_id = $request->tenant_id;

        if (!$tenant_id) {
            return response()->json([
                'status' => false,
                'success' => false,
                'error' => true,
                'message' => 'Tenant id is required',
                'data' => []
            ]);
        }

        if (!in_array($tenant_id, $operator_company)) {
            return response()->json([
                'status' => false,
                'success' => false,
                'error' => true,
                'message' => 'Tenant id is not valid',
                'data' => []
            ]);
        }
    }

    public function operator_company()
    {
        $operator_company = operator()->companies()->get(["id"]);
        $operator_company = $operator_company->pluck("id")->toArray();


        return $operator_company;
    }


    public function bulkImport(Request $request)
{
    $tenant_id = $request->tenant_id;

    if (!$tenant_id) {
        return response()->json(['status' => false, 'message' => 'Tenant ID is required'], 400);
    }

    $exists = DB::table('companies')->where('id', $tenant_id)->exists();
    if (!$exists) {
        return response()->json(['status' => false, 'message' => 'Invalid Tenant ID: Company not found'], 404);
    }

    DB::table('companies')->where('id', $tenant_id)->update([
        'enabled' => 1,
        'is_approved' => 1
    ]);

    if (!$request->hasFile('file')) {
        return response()->json(['status' => false, 'message' => 'No file uploaded'], 400);
    }

    $excelData = \Maatwebsite\Excel\Facades\Excel::toArray([], $request->file('file'));
    $itemRows      = $excelData[0] ?? [];
    $taxRows       = $excelData[1] ?? [];
    $inventoryRows = $excelData[2] ?? [];

    $itemHeader = !empty($itemRows) ? array_map('trim', array_shift($itemRows)) : [];
    $taxHeader  = !empty($taxRows) ? array_map('trim', array_shift($taxRows)) : [];
    $invHeader  = !empty($inventoryRows) ? array_map('trim', array_shift($inventoryRows)) : [];

    foreach ($itemRows as $index => $rowValues) {
        if (empty(array_filter($rowValues))) continue;
        $row = array_combine($itemHeader, $rowValues);

        $itemName = trim($row['name'] ?? '');
        $matchKey = strtolower($itemName);

        $taxRow = null;
        foreach ($taxRows as $tRow) {
            if (isset($tRow[0]) && strtolower(trim($tRow[0])) === $matchKey) {
                $taxRow = array_combine($taxHeader, $tRow);
                break;
            }
        }

        $invRow = null;
        foreach ($inventoryRows as $iRow) {
            if (isset($iRow[0]) && strtolower(trim($iRow[0])) === $matchKey) {
                $invRow = array_combine($invHeader, $iRow);
                break;
            }
        }

        try {
            DB::beginTransaction();

            $sku = $invRow['sku'] ?? ($row['sku'] ?? null);
            $item = Model::where('company_id', $tenant_id)
                ->where(function($q) use ($sku, $itemName) {
                    if ($sku) $q->where('sku', $sku);
                    else $q->where('name->en-GB', $itemName);
                })->first();

            if (!$item) { $item = new Model(); }

            $item->company_id = $tenant_id;
            $item->name = ['en-GB' => $itemName, 'ar-SA' => $row['name_ar'] ?? ''];
            $item->type = $row['type'] ?? 'product';
            $item->short_description = ['en-GB' => $row['short_description'] ?? '', 'ar-SA' => $row['short_description_ar'] ?? ''];
            $item->description = ['en-GB' => $row['long_description'] ?? '', 'ar-SA' => $row['long_description_ar'] ?? ''];
            $item->sale_price = $row['sale_price'] ?? 0;
            $item->purchase_price = $row['purchase_price'] ?? 0;
            $item->enabled = 1;
            $item->is_made_in_saudi = (strtolower($row['saudi_made'] ?? '') == 'true' || ($row['saudi_made'] ?? 0) == 1) ? 1 : 0;
            $item->sku = $sku;
            $item->unit = $invRow['unit'] ?? ($row['unit'] ?? 'Piece');

            $catName = trim($row['category_name'] ?? 'General');
            $catId = DB::table('categories')->where('company_id', $tenant_id)
                ->where(function($q) use ($catName) {
                    $q->where('name', $catName)->orWhere('name->en-GB', $catName);
                })->value('id');

            if (!$catId) {
                $catId = DB::table('categories')->insertGetId([
                    'company_id' => $tenant_id,
                    'name' => json_encode(['en-GB' => $catName, 'ar-SA' => '']),
                    'type' => 'item', 'color' => '#328aef', 'enabled' => 1
                ]);
            }
            $item->category_id = $catId;

            $pCatName = trim($row['marketplace_parent_category'] ?? 'General');
            $pCatId = DB::table('marketplace_categories')->where('name', $pCatName)->whereNull('marketplace_category_id')->value('id');

            if (!$pCatId) {
                $pCatId = DB::table('marketplace_categories')->insertGetId(['name' => $pCatName, 'marketplace_category_id' => null, 'image' => '']);
            }

            $sCatName = trim($row['marketplace_sub_category'] ?? 'General');
            $sCatId = DB::table('marketplace_categories')->where('marketplace_category_id', $pCatId)->where('name', $sCatName)->value('id');

            if (!$sCatId) {
                $sCatId = DB::table('marketplace_categories')->insertGetId(['name' => $sCatName, 'marketplace_category_id' => $pCatId, 'image' => '']);
            }
            $item->marketplace_category_id = $sCatId;

            $item->created_from = 'kpi:ui';

            $item->save();
            DB::commit();

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => false, 'error' => $e->getMessage()], 500);
        }
    }
    return response()->json(['status' => true, 'message' => 'Import completed successfully.']);
    }

    public function updateStatus(Request $request)
    {
    $request->validate([
        'id'      => 'required|integer|exists:items,id',
        'enabled' => 'required|in:0,1,2',
    ]);

    // update the item
    $updated = DB::table('items')
        ->where('id', $request->id)
        ->update([
            'enabled'    => $request->enabled,
            'updated_at' => now()
        ]);

    if ($updated) {
        $messages = [
            0 => 'Item has been disabled',
            1 => 'Item has been approved and enabled',
            2 => 'Item status set to pending'
        ];

        return response()->json([
            'status'  => true,
            'success' => true,
            'message' => $messages[$request->enabled]
        ], 200);
    }

    return response()->json([
        'status'  => false,
        'message' => 'Failed to update status or status unchanged.'
    ], 400);
    }

    public function updateFeatured(Request $request)
    {
    $request->validate([
        'id'          => 'required|integer|exists:items,id',
        'is_featured' => 'required|boolean',
    ]);

    try {
        DB::table('items')
            ->where('id', $request->id)
            ->update([
                'is_featured' => $request->is_featured,
                'updated_at'  => now()
            ]);

        return response()->json([
            'status'  => true,
            'success' => true,
            'message' => 'Item featured status updated successfully!'
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'status'  => false,
            'message' => 'Update failed: ' . $e->getMessage()
        ], 500);
    }
    }

    public function destroy($id)
    {
    $hasDocuments = DB::table('document_items')
        ->where('item_id', $id)
        ->whereNull('deleted_at')
        ->exists();

    if ($hasDocuments) {
        return response()->json([
            'status'  => false,
            'success' => false,
            'error'   => true,
            'message' => 'Item cannot be deleted while linked to active transactions'
        ], 400);
    }

    // if no docuemnts soft delete
    $deleted = DB::table('items')
        ->where('id', $id)
        ->update(['deleted_at' => now()]);

    if ($deleted) {
        return response()->json([
            'status'  => true,
            'success' => true,
            'error'   => false,
            'message' => 'Item deleted successfully.'
        ]);
    }

    return response()->json([
        'status'  => false,
        'success' => false,
        'error'   => true,
        'message' => 'Item not found.'
    ], 404);
    }

}
