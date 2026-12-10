<?php

namespace Modules\Warehouse\Exports;

use App\Abstracts\Export;
use Modules\Warehouse\Helpers\Shelve;
use Modules\Warehouse\Models\WarehouseShelve;

class ExportShelves extends Export
{
    public function collection()
    {
        return WarehouseShelve::with('zone')->collectForExport($this->ids);
    }

    public function map($model): array
    {
        $model->zone = $model->zone->code;
        $model->status = Shelve::STATUS[$model->status];

        return parent::map($model);
    }

    public function fields(): array
    {
        return [
            'zone',
            'code',
            'color',
            'rack',
            'bay',
            'level',
            'position',
            'lenght',
            'width',
            'height',
            'status',
        ];
    }
}
