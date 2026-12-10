<?php

namespace Modules\Warehouse\Imports;

use App\Abstracts\Import;
use Illuminate\Support\Facades\Validator;
use Modules\Inventory\Jobs\Warehouses\CreateWarehouse;
use Modules\Inventory\Models\Warehouse;
use Modules\Warehouse\Http\Requests\BinLocationRequest as Request;
use Modules\Warehouse\Models\BinLocation;
use Modules\Warehouse\Models\WarehouseShelve;

class ImportBinLocations extends Import
{
    public function model(array $row)
    {
        return new BinLocation($row);
    }

    public function map($row): array
    {
        $row = parent::map($row);
        $row = [
            "company_id" => $row['company_id'],
            "warehouse_id" => $this->getWarehouseIdFromName($row),
            "shelve_id" => $this->getShelveIdFromCode($row),
            "code" => (string) $row['code'],
            "width" => (string) $row['width'],
            "length" => (string) $row['length'],
            "height" => (string) $row['height'],
            "is_active" => $row['is_active'],
            "created_by" => (string) $row['created_by'],
            "created_from" => $row['created_from'],
        ];
        return $row;
    }

    public function rules(): array
    {
        return (new Request())->rules();
    }

    public function getShelveIdFromCode($row)
    {
        return WarehouseShelve::where('code', $row['shelve'])->pluck('id')->first();
    }

    public function getWarehouseIdFromName($row)
    {
        $warehouse_id = Warehouse::name($row['warehouse'])->pluck('id')->first();
        if (!empty($warehouse_id)) {
            return $warehouse_id;
        }

        $data = [
            'company_id' => company_id(),
            'name' => $row['warehouse'],
            'enabled' => 1,
        ];

        Validator::validate($data, ['name' => 'string', 'enabled' => 'boolean']);

        $warehouse = $this->dispatch(new CreateWarehouse($data));

        return $warehouse->id;
    }
}
