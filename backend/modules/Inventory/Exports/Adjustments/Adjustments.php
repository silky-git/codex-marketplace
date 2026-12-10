<?php

namespace Modules\Inventory\Exports\Adjustments;



use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Modules\Inventory\Exports\Adjustments\Sheets\Items;

class Adjustments implements WithMultipleSheets
{
    use Exportable;

    public $ids;

    public function __construct($ids = null)
    {
        $this->ids = $ids;
    }

    public function sheets(): array
    {
        return [
            new \Modules\Inventory\Exports\Adjustments\Sheets\Adjustments($this->ids),
            new Items($this->ids),
        ];
    }
}
