<?php

namespace Modules\Inventory\Reports\V2;

use Carbon\Carbon;
use App\Abstracts\V2\Report;
use Modules\Pos\Models\Order;
use App\Models\Document\Document;
use App\Models\Document\DocumentTotal;
use Illuminate\Support\Facades\DB;

class SaleSummaryReport extends Report
{

    public $default_name = 'inventory::general.reports.name.sale_summary';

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
        $data = collect($this->getSalesData());

        $tableFormat = collect($data)->groupBy(function ($item) {
            return substr($item['date'], 0, 10); // Group by date
        })->map(function ($group, $date) {
            return [
                "date" => $date,
                "sales" => $this->formatMoney($group->where('transaction_type', 'Sales')->sum('total_amount')),
                "refunds" => $this->formatMoney($group->where('transaction_type', 'Refunds')->sum('total_amount')),
                "discounts" => $this->formatMoney($group->where('transaction_type', 'Discounts')->sum('total_amount')),
            ];
        })->values()->toArray();

        //make table data to paginate
        $tableFormat = $this->paginate($tableFormat);

        return [
            "statistics" => $this->calculateStatistics($data),
            "table" => $tableFormat,
            "count" => count($data),
            "chart" => $this->generateChart($data),
            'name' => trans($this->default_name),
        ];
    }




    private function getSalesData()
    {
        $startDate = request()->filled('start_date') ? request()->start_date : Carbon::now()->startOfMonth()->format('Y-m-d');
        $endDate = request()->filled('end_date') ? request()->end_date : Carbon::now()->endOfMonth()->format('Y-m-d');

        $startDateTime = '00:00:00';
        $endDateTime = '23:59:59';

        $startDate = $startDate . ' ' . $startDateTime;
        $endDate = $endDate . ' ' . $endDateTime;

        $salesQuery = $this->getDocumentQuery(['sales-order', 'pos-order'],  'Sales', $startDate, $endDate);
        $refundQuery = $this->getDocumentQuery(['credit-note'],  'Refunds', $startDate, $endDate);
        $discountQuery = $this->getDiscountQuery($startDate, $endDate);

        $result = $salesQuery->union($refundQuery)->union($discountQuery)->get();

        return $result;
    }

    private function getDocumentQuery($types, $transactionType, $startDate, $endDate)
    {
        return Document::whereIn('type', $types)
            ->whereIn('status', ['paid', 'processed'])
            ->where('amount', '>', 0)
            ->whereBetween('issued_at', [$startDate, $endDate])
            ->selectRaw("'{$transactionType}' AS transaction_type, SUM(amount) AS total_amount, issued_at AS date")
            ->groupBy('date');
    }

    private function getDiscountQuery($startDate, $endDate)
    {
        return DocumentTotal::join('documents', 'document_totals.document_id', '=', 'documents.id')
            ->where('document_totals.code', 'discount')
            ->whereIn('documents.status', ['paid', 'processed'])
            ->whereBetween('documents.issued_at', [$startDate, $endDate])
            ->selectRaw("'Discounts' AS transaction_type, SUM(document_totals.amount) AS total_amount, documents.issued_at AS date")
            ->groupBy('date');
    }

    private function calculateStatistics($data)
    {
        $totalRefund = collect($data)->where('transaction_type', "Refunds")->sum('total_amount');
        $totalSales = collect($data)->whereIn('transaction_type', ["Sales"])->sum('total_amount');
        $totalDiscounts = collect($data)->where('transaction_type', "Discounts")->sum('total_amount');

        return collect([
            'total_sales' => $this->createStatisticItem('sales', $totalSales),
            'total_refund' => $this->createStatisticItem('refunds', $totalRefund),
            'total_discounts' => $this->createStatisticItem('discounts', $totalDiscounts),
            'cost_of_goods_sold' => $this->createStatisticItem('cost_of_goods_sold', 20),
            'net_sales' => $this->createStatisticItem('net_sales', $totalSales - $totalRefund - $totalDiscounts),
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
                "title" => trans("reports.date"),
                "value" => "date",
            ],
            [
                "title" => trans("reports.sales"),
                "value" => "sales"
            ],
            [
                "title" => trans("reports.refunds"),
                "value" => "refunds"
            ],
            [
                "title" => trans("reports.discounts"),
                "value" => "discounts"
            ],

        ];
    }
}
