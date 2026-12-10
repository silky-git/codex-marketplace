<?php

namespace Modules\Inventory\Reports\V2;

use Carbon\Carbon;
use App\Abstracts\V2\Report;
use Modules\Inventory\Models\Item;
use Modules\Pos\Models\Order;
use App\Models\Document\Document;
use App\Models\Document\DocumentTotal;
use Illuminate\Support\Facades\DB;

class InventorySummary extends Report
{

    public $default_name = 'inventory::general.reports.name.inventory_summary';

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
                "item" => $row->item_name ?? "",
                "category" => $row->item->category->name ?? '',
                "stock_level" => $row->item->inventory()->sum('opening_stock') ?? 0,
                "quantity" => $this->getTotalSoldItems($row) ?? 0,
                "sales_price" => $this->formatMoney($this->getTotalOfSoldItems($row)) ?? 0,
                "purchase_prices" => $this->formatMoney($row->item->bill_items->sum('total')) ?? 0,
                "discounts" => 0,
                'net_sales' => $this->formatMoney($this->getTotalOfSoldItems($row) - $row->item->bill_items->sum('total')),
            ];
        })->values()->toArray();

        //make table data to paginate
        $tableFormat = $this->paginate($tableFormat);

        return [
            "statistics" => $this->calculateStatistics($data),
            "table" => $tableFormat,
            "count" => count($data),
            "chart" => $this->generateChart($data),
            'filters' => [
                [
                    'key'   =>  "warehouse_id"
                ],
                [
                    'key'   =>  "customer_id"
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
        return Item::whereBetween('created_at', [$startDate, $endDate])->get();
    }


    private function calculateStatistics($data)
    {
        $data = $data->map(function ($row) {
            return [
                "quantity" => $this->getTotalSoldItems($row) ?? 0,
                "sale_price" => $this->getTotalOfSoldItems($row) ?? 0,
                "purchase_price" => $row->item->bill_items->sum('total') ?? 0,
            ];
        })->values();

        $totalItems = $data->count();
        $totalSoldItems = $data->sum('quantity');
        $totalSales = $this->formatMoney($data->sum('sale_price'));
        $netSales = $this->formatMoney($data->sum('sale_price') - $data->sum('purchase_price'));

        return collect([
            'total_items' => $this->createStatisticItem('total_items', $totalItems),
            'total_sold_items' => $this->createStatisticItem('total_sold_items', $totalSoldItems),
            'total_amount' => $this->createStatisticItem('total_amount', $totalSales),
            'net_sales' => $this->createStatisticItem('net_sales', $netSales),
        ])->values()->toArray();
    }

    private function createStatisticItem($title, $amount)
    {
        return [
            "title" => trans("reports.{$title}"),
            "amount" => $amount,
        ];
    }

    private function generateChart($data = [])
    {
        $sales = collect(Item::count());

        $categories = $sales->keys()->toArray();
        $series = $sales->values()->toArray();

        return [
            [
                "name" => "ColumnChart",
                "categories" => $categories,
                "series" => $series,
            ]
        ];
    }


    public function getTableHeader()
    {
        return [
            [
                "title" => "Item",
                "value" => "item",
            ],
            [
                "title" => "Category",
                "value" => "category",
            ],
            [
                "title" => "Stock_level",
                "value" => "stock_level",
            ],
            [
                "title" => "Quantity",
                "value" => "quantity",
            ],
            [
                "title" => "Sales_price",
                "value" => "sales_price",
            ],
            [
                "title" => "Purchase_prices",
                "value" => "purchase_prices",
            ],
            [
                "title" => "Discounts",
                "value" => "discounts",
            ],
            [
                "title" => "Net Sales",
                "value" => "net_sales",
            ],


        ];
    }

    public function getTotalSoldItems($item)
    {
        $inv_item = Item::find($item['id']);
        $invoice = $inv_item->item->document_items->sum('quantity');
        $pos_invoice = $inv_item->item->document_items->sum('quantity');
        return $invoice + $pos_invoice;
    }

    public function getTotalOfSoldItems($item)
    {
        $inv_item = Item::find($item['id']);
        $invoice = $inv_item->item->document_items->sum('total');
        $pos_invoice = $inv_item->item->document_items->sum('total');
        return $invoice + $pos_invoice;
    }
    public function getTotalDisscountOfSoldItems($item)
    {
        $inv_item = Item::find($item['id']);
        $discount = $inv_item->item->document_items->sum('discount');
        return $discount;
    }
}
