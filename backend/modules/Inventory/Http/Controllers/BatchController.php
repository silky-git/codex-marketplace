<?php

namespace Modules\Inventory\Http\Controllers;

use App\Traits\Modules;
use App\Traits\Currencies;
use App\Models\Common\Item;
use App\Abstracts\Http\Controller;
use Modules\Inventory\Traits\Barcode;
use Modules\Inventory\Models\Warehouse;
use Modules\Inventory\Http\Requests\Item as Request;
use App\Models\Common\Contact;
use Modules\Inventory\Models\InventoryItemBatch;
use Modules\Inventory\Models\Item as InventoryItem;

class BatchController extends Controller
{
    use Barcode, Currencies, Modules;

    public function __construct()
    {
        $this->middleware('subscription')->only('create', 'store', 'import');
    }

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        $search = request('search');

        if (empty($search)) {
            $batches = InventoryItemBatch::with('inventoryItems', 'inventoryItems.item')->collect();
        } else {
            $cleanSearch = strtolower(trim($search, '" '));

            $batches = InventoryItemBatch::with('inventoryItems', 'inventoryItems.item')
                ->where(function($query) use ($cleanSearch) {
                    $query->whereRaw('LOWER(number) LIKE ?', ["%{$cleanSearch}%"])
                        ->orWhereHas('inventoryItems.item', function($q) use ($cleanSearch) {
                            $q->whereRaw('LOWER(name) LIKE ?', ["%{$cleanSearch}%"]);
                        })
                        ->orWhereHas('inventoryItems', function($q) use ($cleanSearch) {
                            $q->whereRaw('LOWER(barcode) LIKE ?', ["%{$cleanSearch}%"]);
                        });
                })
                ->paginate(50);
        }

        return view('inventory::batches.index', compact('batches'));
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        foreach (json_decode(setting('inventory.units')) as $key => $value) {
            $units[$value] = $value;
        }
        $warehouses = Warehouse::enabled()->pluck('name', 'id');
        $vendors = Contact::vendor()->get();
        $items = Item::whereHas('category', function ($q) {
            return $q->where('has_batches', '1');
        })->take(setting('default.select_limit'))->pluck('name', 'id');
        return view(
            'inventory::batches.create',
            compact(
                'units',
                'warehouses',
                'vendors',
                'items',
            )
        );
    }

    public function store(Request $request)
    {
    }

    public function edit($batch_id)
    {
        $batch = InventoryItemBatch::find($batch_id);

        $inventory_items = InventoryItem::where('batch_id', $batch_id)->get();

        foreach ($inventory_items as $inventory_item) {
            $binlocations = optional(Warehouse::where('id', $inventory_item->warehouse_id)->first())->binLocations()->get();
            $inventory_item['binlocations'] = $binlocations->map(function ($binlocation) {
                return [
                    'id' => $binlocation->id,
                    'name' => $binlocation->code,
                ];
            });
        }

        foreach (json_decode(setting('inventory.units')) as $key => $value) {
            $units[$value] = $value;
        }

        $warehouses = Warehouse::enabled()->pluck('name', 'id');
        $vendors = Contact::vendor()->get();

        $item = null;

        $items = Item::whereHas('category', function ($q) {
            return $q->where('has_batches', '1');
        })->take(setting('default.select_limit'))->pluck('name', 'id');

        return view(
            'inventory::batches.edit',
            compact(
                'item',
                'batch',
                'units',
                'warehouses',
                'vendors',
                'inventory_items',
                'items'
            )
        );
    }

    /**
     * Print the barcode.
     *
     * @param  Batch $batch
     *
     * @return Response
     */
    public function printBarcode(InventoryItemBatch $batch)
    {
        $barcode = $this->getBarcode($batch);

        $view = view('inventory::partials.print_batches_barcode.print_barcode', compact('batch', 'barcode'));

        return mb_convert_encoding($view, 'HTML-ENTITIES', 'UTF-8');
    }
}
