<?php

namespace Modules\Inventory\Exports\Adjustments\Sheets;


use App\Abstracts\Export;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Modules\Inventory\Exports\Adjustments\Sheets\Items;
use Modules\Inventory\Exports\Items\Sheets\Items as CoreItems;
use Modules\Inventory\Models\Adjustment as Model;

class Adjustments extends Export
{
    public function collection()
    {
        $model = Model::usingSearchString(request('search'));

        if (!empty($this->ids)) {
            $model->whereIn('id', (array) $this->ids);
        }

        return $model->cursor();
    }

    public function map($model): array
    {
        $model['warehouse_name'] = $model->warehouse->name;

        return parent::map($model);
    }

    public function fields(): array
    {
        return [
            'adjustment_number',
            'warehouse_name',
            'reason',
            'description',
            'date',
        ];
    }
}
