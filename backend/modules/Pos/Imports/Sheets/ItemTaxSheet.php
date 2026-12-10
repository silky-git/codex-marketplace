<?php

namespace Modules\Pos\Imports\Sheets;

use App\Traits\Jobs;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Modules\Pos\Jobs\CreateOrder;

class ItemTaxSheet implements ToCollection, WithHeadingRow
{
    public function collection(Collection $rows)
    {
        return $rows;

    }
}
