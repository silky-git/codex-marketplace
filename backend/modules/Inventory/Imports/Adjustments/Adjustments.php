<?php

namespace Modules\Inventory\Imports\Adjustments;

use Carbon\Carbon;
use App\Abstracts\Import;
use App\Models\Common\Item;
use Modules\Inventory\Models\Warehouse;
use Modules\Inventory\Traits\Inventory;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Modules\Warehouse\Models\BinLocation;
use Modules\Inventory\Models\Adjustment as Model;
use Modules\Inventory\Models\Item as InventoryItem;
use Modules\Inventory\Http\Requests\Adjustment as Request;
use Modules\Inventory\Jobs\Items\CreateInventoryItem;
use Modules\Inventory\Jobs\Adjustments\CreateAdjustmentItem;
use Modules\Inventory\Jobs\Histories\CreateHistory;
use App\Models\Common\Company;

class Adjustments extends Import
{
    use Inventory;

    private const DATE_FORMAT = 'Y-m-d';

    public function model(array $row)
    {
        $this->validateRow($row);
        return $this->processRowData($row);
    }

    protected function processRowData(array $data): Model
    {
        return \DB::transaction(function () use ($data) {
            $model = Model::create($data);
            $this->adjustQuantities($data, $model);
            $this->logAdjustment($data, $model);

            $this->increaseNextAdjustmentNumber();

            return $model;
        });
    }

    private function adjustQuantities(array $data, Model $model)
    {
        $this->updateSourceQuantity($data, $model->warehouse_id, $model->bin_location);

        if (!empty($data['to_warehouse_id'])) {
            $this->updateDestinationQuantity($data, $model->to_warehouse_id, $model->to_bin_location);
        }

        $adjustmentItemRequest = $this->prepareAdjustmentItemRequest($data, $model);
        $this->dispatch(new CreateAdjustmentItem($adjustmentItemRequest));
    }

    private function logAdjustment(array $data, Model $model)
    {
        $user = auth()->check() ? auth()->user() : Company::find(company_id())->users()->first();

        $historyData = [
            'company_id'   => company_id(),
            'user_id'      => $user->id,
            'item_id'      => $data['item_id'],
            'type_id'      => $model->id,
            'type_type'    => get_class($model),
            'warehouse_id' => $model->warehouse_id,
            'quantity'     => $data['adjusted_quantity'],
        ];

        $this->dispatch(new CreateHistory($historyData));
    }

    private function updateSourceQuantity(array $data, $warehouse, $binLocation = null)
    {
        $inventoryItem = InventoryItem::where('warehouse_id', $warehouse)
            ->when($binLocation, fn($query) => $query->where('bin_location_id', $binLocation))
            ->where('item_id', $data['item_id'])
            ->first();

        $newQuantity = $inventoryItem->opening_stock - $data['adjusted_quantity'];
        $inventoryItem->update(['opening_stock' => $newQuantity]);
    }

    private function updateDestinationQuantity(array $data, $warehouseId, $binLocation = null)
    {
        $inventoryItem = InventoryItem::where('warehouse_id', $warehouseId)
            ->when($binLocation, fn($query) => $query->where('bin_location_id', $binLocation))
            ->where('item_id', $data['item_id'])
            ->first();


        if (!$inventoryItem) {
            $inventoryItemRequest = $this->prepareInventoryItemRequest($data, $warehouseId, $binLocation);
            $this->dispatch(new CreateInventoryItem($inventoryItemRequest));
        } else {
            $newQuantity = $inventoryItem->opening_stock + $data['adjusted_quantity'];
            $inventoryItem->update(['opening_stock' => $newQuantity]);
        }
    }

    private function prepareAdjustmentItemRequest(array $data, Model $model): array
    {
        $item_quantity = InventoryItem::where('warehouse_id', $data['warehouse_id'] ?? null)
            ->when(isset($data['bin_location']), fn($query) => $query->where('bin_location_id', $data['bin_location']))
            ->where('item_id', $data['item_id'])
            ->first()->value('opening_stock');

        return [
            'company_id'        => company_id(),
            'adjustment_id'     => $model->id,
            'item_id'           => $data['item_id'],
            'item_quantity'     => $item_quantity,
            'adjusted_quantity' => $data['adjusted_quantity'],
        ];
    }

    private function prepareInventoryItemRequest(array $data, $warehouseId, $binLocation): array
    {
        $item_sku = Item::find($data['item_id'])->value('sku');
        return [
            'company_id'         => company_id(),
            'item_id'            => $data['item_id'],
            'opening_stock'      => $data['adjusted_quantity'],
            'opening_stock_value' => $data['adjusted_quantity'],
            'warehouse_id'       => $warehouseId,
            'bin_location_id'    => $binLocation,
            'sku'                => $item_sku,
            'created_from'       => $data['created_from'],
            'created_by'         => auth()->id(),
            'batch_id'           => $data['batch_id'] ?? null,
            'barcode'            => $item_sku,
            "reserved_stock"     => 0,
            "reorder_level" => 0,
        ];
    }

    public function map($row): array
    {
        $row = parent::map($row);

        $requiredColumns = collect([
            'item',
            'warehouse',
            'bin_location_code',
            'destination_warehouse',
            'destination_bin_location_code',
            'reason',
            'description',
            'spoilage_quantity'
        ]);

        $headers = collect($row)->keys();

        $missingColumns = $requiredColumns->diff($headers);

        if ($missingColumns->isNotEmpty()) {
            throw new ValidationException(Validator::make([], []), "The following columns are missing: " . $missingColumns->implode(', '));
        }

        return [
            'item'                    => $row['item'] ?? "",
            'warehouse'               => $row['warehouse'] ?? "",
            'bin_location'            => null,
            'destination_warehouse'   => $row['destination_warehouse'] ?? "",
            'to_bin_location'         => null,
            'reason'                  => $row['reason'] ?? "",
            'description'             => $row['description'] ?? "",
            'adjusted_quantity'       => $row['spoilage_quantity'] ?? 0,
            'created_from'            => 'adjustment:import',
            'date'                    => Carbon::now()->format(self::DATE_FORMAT),
            'item_id'                 => Item::name($row['item'])->value('id'),
            'adjustment_number'       => $this->getNextAdjustmentNumber(),
            'warehouse_id'            => Warehouse::name($row['warehouse'])->value('id'),
            'to_warehouse_id'         => Warehouse::name($row['destination_warehouse'])->value('id'),
            'company_id'              => company_id(),
        ];
    }

    public function rules(): array
    {
        $rules = (new Request())->rules();
        unset($rules['warehouse_id'], $rules['items.*.item_id'], $rules['items.*.item_quantity'], $rules['items.*.adjusted_quantity']);

        return array_merge($rules, [
            'warehouse'             => ['required', 'string'],
            'destination_warehouse' => ['required', 'string','different:warehouse', $this->warehouseExistsRule()],
            'bin_location'          => ['nullable', 'string', $this->binLocationExistsRule()],
            'to_bin_location'       => ['nullable', 'string', $this->binLocationExistsRule()],
            'reason'                => ['required', 'string'],
            'item'                  => ['required', 'string', $this->itemExistsRule()],
        ]);
    }


    private function warehouseExistsRule()
    {
        return function ($attribute, $value, $fail) {
            if (!Warehouse::name($value)->exists()) {
                $fail("The warehouse '$value' does not exist in the inventory.");
            }
        };
    }

    protected function validateRow(array $row)
    {
        $validator = Validator::make($row, [
            'warehouse'             => ['required', $this->validateItemInWarehouse($row)],
            // 'destination_warehouse' => ['required', $this->validateItemInWarehouse($row)],
            'adjusted_quantity'     => ['required', 'numeric', $this->validateAdjustedQuantity($row)],
        ]);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }
    }

    private function binLocationExistsRule()
    {
        return function ($attribute, $value, $fail) {
            if (!BinLocation::where("code", $value)->exists()) {
                $fail("The bin location code '$value' does not exist in the inventory.");
            }
        };
    }

    private function itemExistsRule()
    {
        return function ($attribute, $value, $fail) {
            if (!Item::name($value)->exists()) {
                $fail("The item name '$value' does not exist in the inventory.");
            }
        };
    }

    private function validateItemInWarehouse(array $row)
    {
        return function ($attribute, $value, $fail) use ($row) {
            if (!InventoryItem::where('item_id', $row['item_id'])
                ->where('warehouse_id', $row['warehouse_id'])
                ->exists()) {
                $fail("The item '{$row['item']}' is not available in the specified warehouse '{$row['warehouse']}'.");
            }
        };
    }

    private function validateAdjustedQuantity(array $row)
    {
        return function ($attribute, $value, $fail) use ($row) {
            $inventoryItem = InventoryItem::where('item_id', $row['item_id'])
                ->where('warehouse_id', $row['warehouse_id'])
                ->first();

            if ($inventoryItem && $inventoryItem->opening_stock < $row['adjusted_quantity']) {
                $fail("The adjusted quantity '{$row['adjusted_quantity']}' is greater than the available quantity '{$inventoryItem->opening_stock}' in the warehouse '{$row['warehouse']}'.");
            }
        };
    }
}
