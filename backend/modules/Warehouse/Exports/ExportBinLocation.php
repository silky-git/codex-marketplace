<?php

namespace Modules\Warehouse\Exports;

use App\Abstracts\Export;
use Modules\Warehouse\Helpers\BinLocation as Bin;
use Modules\Warehouse\Models\BinLocation;

class ExportBinLocation extends Export
{
    public function collection()
    {
        return BinLocation::with('shelve')->collectForExport($this->ids);
    }

    public function map($model): array
    {
        $model->shelve = $model->shelve?->code;
        $model->activation = Bin::ACTIVATION[$model->is_active];

        return parent::map($model);
    }

    public function fields(): array
    {
        return [
            'shelve',
            'code',
            'length',
            'width',
            'height',
            'activation',
        ];
    }
}
