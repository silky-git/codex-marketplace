<?php

namespace Modules\Inventory\Reports\V2;

use App\Abstracts\V2\Report;
use App\Models\Document\Document;
use App\Models\Document\DocumentItem;
use App\Models\Document\DocumentTotal;
use App\Models\Setting\Category;
use Carbon\Carbon;
use Modules\Pos\Models\CashRegister;
use function collect;
use function request;
use function trans;

class CategorySalesReport extends Report
{

    public $default_name = 'inventory::general.category_sales_report';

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
        $data = collect($this->getShiftData());
        $tableFormat = collect($data)->map(function ($row) {
            return [
                "category" => $row->name,
                "total_sales" =>   $this->getCategoryItemsTotalSales($row),
                "percentage" => round(($this->getCategoryItemsTotalSales($row) / $this->getAllItemTotal() ?? 1) * 100, 2) . "%",
            ];
        })->values()->toArray();

        //make table data to paginate
        $tableFormat = $this->paginate($tableFormat);
        return [
            "statistics" => [],
            "table" => $tableFormat,
            "count" => count($data),
            "chart" => [],
        ];
    }




    private function getShiftData()
    {
        $startDate = request()->filled('start_date') ? request()->start_date : Carbon::now()->startOfMonth()->format('Y-m-d');
        $endDate = request()->filled('end_date') ? request()->end_date : Carbon::now()->endOfMonth()->format('Y-m-d');

        $startDateTime = '00:00:00';
        $endDateTime = '23:59:59';

        $startDate = $startDate . ' ' . $startDateTime;
        $endDate = $endDate . ' ' . $endDateTime;

        //   $salesQuery = $this->getDocumentQuery(['sales-order', 'pos-order'],  'Sales', $startDate, $endDate);
        // $refundQuery = $this->getDocumentQuery(['credit-note'],  'Refunds', $startDate, $endDate);
        //  $discountQuery = $this->getDiscountQuery($startDate, $endDate);

        $result = $this->getShiftQuery($startDate, $endDate);

        return $result;
    }

    private function getShiftQuery($startDate, $endDate)
    {
        $startDate = request()->filled('start_date') ? request()->start_date : Carbon::now()->startOfYear()->format('Y-m-d');
        $endDate = request()->filled('end_date') ? request()->end_date : Carbon::now()->endOfYear()->format('Y-m-d');

        return Category::item()->enabled()->orderBy('name')->whereBetween('created_at', [$startDate, $endDate])->get();
    }

    private function calculateStatistics()
    {

        return collect([
            'category' => 0,
            'total_sales' => 0,
            'percentage' => 0,
        ])->values()->toArray();
    }

    private function createStatisticItem($title, $amount)
    {
        return [
            "title" => trans("reports.{$title}"),
            "amount" => $this->formatMoney($amount),
        ];
    }

    private function generateChart($data = [])
    {
        $sales = collect($data)->whereIn('transaction_type', ["Sales"])->groupBy(function ($val) {
            return Carbon::parse($val["date"])->format('Y-M');
        })->map(function ($item) {
            return $item->sum('total_amount');
        });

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
                "title" => "Category",
                "value" => "category",
            ],
            [
                "title" => "Total Sales",
                "value" => "total_sales"
            ],
            [
                "title" => "%",
                "value" => "percentage"
            ],
        ];
    }


    public function getCategoryItemsTotalSales($category)
    {
        $items = $category->items;
        $itemIds = [];
        foreach ($items as $item) {
            array_push($itemIds, $item->id);
        }
        $total = $this->getItemsTotalSales($itemIds);
        return $total;
    }

    public function getItemsTotalSales($itemIds)
    {
        $total = DocumentItem::whereIn('type', ['sales-order', 'pos-order'])
            ->whereIn('item_id', $itemIds)
            ->where('total', '>', 0)
            ->sum('total');
        return $total;
    }


    public function getAllItemTotal()
    {
        $total = DocumentItem::whereIn('type', ['sales-order', 'pos-order'])
            ->where('total', '>', 0)
            ->sum('total');
        return $total;
    }
}
