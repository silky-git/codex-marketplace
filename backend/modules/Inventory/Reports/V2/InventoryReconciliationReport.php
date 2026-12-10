<?php

namespace Modules\Inventory\Reports\V2;

use Carbon\Carbon;
use App\Abstracts\V2\Report;
use App\Models\Common\Item;
use Illuminate\Support\Facades\DB;

class InventoryReconciliationReport extends Report
{

    public $default_name = 'inventory::general.reports.name.inventory_reconciliation';

    public $category = 'inventory::general.name';

    public $icon = 'inventory_2';

    public $type = 'summary';

    public $chart = [
        'bar' => [
            'colors' => [
                '#fb7185',
            ],
        ],
        'donut' => [
            //
        ],
    ];


    public $headers = [];


    public function getData()
    {
        $data = collect($this->getItemData());

        $tableFormat = collect($data)->map(function ($row) {
            return [
                "item"          => $row->name ?? "",
                "total_Stock"   => $row->inventory()?->sum('opening_stock') + $row->inventory()?->sum('reserved_stock') ,
                "current_Stock" => $row->inventory()?->sum('opening_stock') ?? 0,
                "Purchases"     => $row->bill_items?->sum('quantity') ?? 0,
                "Returns"       => $row->credit_note_items?->sum('quantity') ?? 0,
                "Sales"         => $row->invoice_items?->sum('quantity') ?? 0,
            ];
        })->values()->toArray();

        //make table data to paginate
        $tableFormat = $this->paginate($tableFormat);

        return [
            "statistics" => 0,
            "table" => $tableFormat,
            "count" => count($data),
            "chart" => 0,
            'filters' => [
                [
                    'key'   =>  "warehouse_id"
                ],
                [
                    'key'   =>  "category_id"
                ],

            ],
            'name' => trans($this->default_name),
        ];
    }




    private function getItemData()
    {
        $startDate = request()->filled('start_date') ? request()->start_date : Carbon::now()->startOfMonth()->format('Y-m-d');
        $endDate = request()->filled('end_date') ? request()->end_date : Carbon::now()->endOfMonth()->format('Y-m-d');

        $startDateTime = '00:00:00';
        $endDateTime = '23:59:59';

        $startDate = $startDate . ' ' . $startDateTime;
        $endDate = $endDate . ' ' . $endDateTime;



        $result =  $this->getItemQuery($startDate, $endDate);;

        return $result;
    }

    private function getItemQuery($startDate, $endDate)
    {
        return Item::get();
    }


    public function getTableHeader()
    {
        return [
            [
                "title" =>"ProductName",
                "value" => "item",
            ],
            [
                "title" =>"totalStock",
                "value" => "total_Stock",
            ],
            [
                "title" =>"currentStock",
                "value" => "current_Stock",
            ],
            [
                "title" =>"Purchases",
                "value" => "Purchases",
            ],
            [
                "title" =>"Returns",
                "value" => "Returns",
            ],
              [
                "title" =>"Sales",
                "value" => "Sales",
            ],


        ];
    }
}
