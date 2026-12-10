<?php

namespace Modules\Pos\Imports;

use Carbon\Carbon;
use App\Traits\Jobs;
use Illuminate\Http\Request;
use Modules\Pos\Jobs\CreateOrder;
use Illuminate\Support\Collection;
use App\Abstracts\ImportMultipleSheets;
use Modules\Pos\Imports\Sheets\ItemsSheet;
use Modules\Pos\Imports\Sheets\OrdersSheet;
use Maatwebsite\Excel\Concerns\ToCollection;
use Modules\Pos\Imports\Sheets\ItemTaxSheet;
use Modules\Pos\Imports\Sheets\PaymentsSheet;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class OrdersImport extends ImportMultipleSheets
{
    public function sheets(): array
    {
        return [
            'orders'=> new OrdersSheet(),
            'items' => new ItemsSheet(),
            'item_taxes' => new ItemTaxSheet(),
            'payments' => new PaymentsSheet(),
        ];
    }
}
