<?php

namespace Modules\Pos\Reports\V2;

use App\Abstracts\V2\Report;
use Carbon\Carbon;
use Modules\Pos\Models\CashRegister;
use function collect;
use function request;
use function trans;

class EmployeeShiftReport extends Report
{

    public $default_name = 'pos::general.employee_shift_report';

    public $category = 'pos::general.name';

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
                "employee" => $row->user->name ?? "N/A",
                "branch" => $row->warehouse['name'] ?? '',
                "shifts" => $row->user->cashRegister->count() ?? 0,
                "hours" => $this->getTotalOfCashRegisterHours($row->user->cashRegister),
                "payments" =>  $this->formatMoney($row->user->cashRegister->sum('closing_amount')),
            ];
        })->values()->toArray();

        //make table data to paginate
        $tableFormat = $this->paginate($tableFormat);
        return [
            "statistics" => [],
            "table" => $tableFormat,
            "count" => count($data),
            "chart" =>[],
            'name' => trans($this->default_name),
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

        $result = $this->getShiftQuery($startDate,$endDate);

        return $result;
    }

    private function getShiftQuery($startDate, $endDate)
    {
        $startDate = request()->filled('start_date') ? request()->start_date : Carbon::now()->startOfYear()->format('Y-m-d');
        $endDate = request()->filled('end_date') ? request()->end_date : Carbon::now()->endOfYear()->format('Y-m-d');

        return CashRegister::whereBetween('created_at',[$startDate,$endDate])->get();
    }

    private function calculateStatistics()
    {

        return collect([
            'total_sales' => 0,
            'total_refund' => 0,
            'total_discounts' => 0,
            'cost_of_goods_sold' => 0,
            'net_sales' => $this->createStatisticItem('net_sales', 0),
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
                "title" => trans("reports.Employee"),
                "value" => "employee",
            ],
            [
                "title" => trans("reports.Branch"),
                "value" => "branch"
            ],
            [
                "title" => trans('reports.Shifts'),
                "value" => "shifts"
            ],
            [
                "title" => trans('reports.Hours'),
                "value" => "hours"
            ],
            [
                "title" => trans('reports.Payments'),
                "value" => "payments"
            ],

        ];
    }

    public function getTotalOfCashRegisterHours($cashRegisters){
        $hours=0;
        foreach ($cashRegisters as $one){
            $hours+=$one->getHours();
        }
        return $hours;
    }
}
