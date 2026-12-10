<?php

namespace Modules\Warehouse\Imports;

use App\Abstracts\Import;
use Illuminate\Support\Facades\Validator;
use Modules\Warehouse\Http\Requests\ShelveRequest as Request;
use Modules\Warehouse\Http\Requests\ZoneRequest;
use Modules\Warehouse\Jobs\Zones\CreateZone;
use Modules\Warehouse\Models\WarehouseShelve;
use Modules\Warehouse\Models\WarehouseZone;

class ImportShelves extends Import
{
    public function model(array $row)
    {
        return new WarehouseShelve($row);
    }

    public function map($row): array
    {
        $row = parent::map($row);
        $row = [
            "company_id" => $row['company_id'],
            "zone_id" => $this->getZoneIdFromCode($row),
            "color" => $row['color'] ?? 'green-600',
            "lenght" => (string) $row['lenght'],
            "width" => (string) $row['width'],
            "height" => (string) $row['height'],
            "status" => $row['status'],
            "rack" => (string) $row['rack'],
            "bay" => (string) $row['bay'],
            "level" => (string) $row['level'],
            "position" => (string) $row['position'],
            "created_by" => (string) $row['created_by'],
            "created_from" => $row['created_from'],
        ];
        return $row;
    }

    public function rules(): array
    {
        return (new Request())->rules();
    }

    public function getZoneIdFromCode($row, $warehouse = 1)
    {
        $zone_id = WarehouseZone::where('code', $row['zone'])->pluck('id')->first();

        if (!empty($zone_id)) {
            return $zone_id;
        }

        $data = [
            'company_id' => company_id(),
            'code' => $row['zone'],
            'warehouse_id' => $warehouse,
        ];

        Validator::validate($data, [(new ZoneRequest())->rules()]);

        $zone = $this->dispatch(new CreateZone($data));

        return $zone->id;
    }
}
