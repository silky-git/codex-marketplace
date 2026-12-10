<?php

namespace Modules\Pos\Reports\V2;

use Carbon\Carbon;
use App\Abstracts\V2\Report;
use App\Models\Banking\Transaction;
use Illuminate\Support\Facades\Log;
use Modules\Inventory\Models\Warehouse;

class SalesTransactions extends Report
{

    public $default_name = 'pos::general.sales_transactions_report';

    public $category = 'pos::general.name';

    public $icon = 'attach_money';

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
        try {
            $data = $this->getTransactionData();
            $tableFormat = collect($data)->map(function ($row) {
                $warehouseName = "";
                if (count($row->document?->inventoryDocumentItems) > 0) {
                    $warehouseName = $row->document?->inventoryDocumentItems[0]?->warehouse?->name;
                }
                return [
                    "type" => $row->document?->type,
                    "document_number" => $row->document?->document_number,
                    "order_number" => $row->document?->order_number,
                    "warehouse_name" => $warehouseName,
                    "paid_at" => Carbon::parse($row->paid_at)->format('d-m-Y'),
                    "contact_name" => $row->document?->contact_name,
                    "total_amount" => $row->document?->amount,
                    "paid_amount" => $row->amount,
                    "payment_type" => $row->payment_method == "offline-payments.bank_card.pos" ? trans("pos::pos.card") : trans("pos::pos.cash"),
                    "mada_approved_ref" => $row->mada_approved_ref ?? null,
                ];
            })->values()->toArray();

            //make table data to paginate
            $tableFormat = $this->paginate($tableFormat);

            return [
                "statistics" => $this->calculateStatistics($data),
                "table" => $tableFormat,
                "count" => count($data),
                "chart" => [],
                "warehousesFilter" => [
                    'label' => 'Select Warehouse',
                    'data' => Warehouse::all(['id', 'name'])->map(function ($warehouse) {
                        return [
                            'id' => $warehouse->id,
                            'name' => $warehouse->name,
                        ];
                    })->toArray(),
                ],
                'name' => trans($this->default_name),
            ];
        } catch (\Exception $e) {
            Log::error($e->getMessage());
        }
    }




    private function getTransactionData()
    {
        $startDate = request()->filled('start_date') ? request()->start_date : Carbon::now()->startOfMonth()->format('Y-m-d');
        $endDate = request()->filled('end_date') ? request()->end_date : Carbon::now()->endOfMonth()->format('Y-m-d');

        $startDateTime = '00:00:00';
        $endDateTime = '23:59:59';

        $startDate = $startDate . ' ' . $startDateTime;
        $endDate = $endDate . ' ' . $endDateTime;

        $warehouseId = request()->warehouse_id;



        $result =  $this->getTransactionQuery($startDate, $endDate, $warehouseId);

        return $result;
    }

    private function getTransactionQuery($startDate, $endDate, $warehouseId)
    {
        return Transaction::whereBetween('created_at', [$startDate, $endDate])
            ->whereHas('document', function ($q) use ($warehouseId) {
                $q->whereIn('type', ['pos-order', 'credit-note']);
                $q->when(isset($warehouseId), function ($q) use ($warehouseId) {
                    $q->whereHas('inventoryDocumentItems', function ($subWarehouseQuery) use ($warehouseId) {
                        $subWarehouseQuery->where('warehouse_id', $warehouseId);
                    });
                });
            })->with(['document', 'document.inventoryDocumentItems', 'document.inventoryDocumentItems.warehouse'])->get();
    }

    public function getTableHeader()
    {
        return [
            [
                "title" => "type",
                "value" => "type",
            ],
            [
                "title" => "document number",
                "value" => "document_number",
            ],
            [
                "title" => "order number",
                "value" => "order_number",
            ],
            [
                "title" => "warehouse name",
                "value" => "warehouse_name",
            ],
            [
                "title" => "paid at",
                "value" => "paid_at",
            ],
            [
                "title" => "customer name",
                "value" => "contact_name",
            ],
            [
                "title" => "total amount",
                "value" => "total_amount",
            ],
            [
                "title" => "paid amount",
                "value" => "paid_amount",
            ],

            [
                "title" => "payment type",
                "value" => "payment_type",
            ],

            [
                "title" => trans('pos::pos.approved_code') . ' (Mada)',
                "value" => "mada_approved_ref",
            ]



        ];
    }
    private function calculateStatistics($data)
    {
        $dataCollection = collect($data);

        $statistics = [
            $this->getDocumentStatistics('Total Transactions', $dataCollection),
            $this->getDocumentStatistics('Total Pos Orders', $dataCollection, $this->posOrderCriteria()),
            $this->getDocumentStatistics('Total Credit Notes', $dataCollection, $this->creditNoteCriteria()),
            // Add more statistics here with different criteria if needed
        ];

        return $statistics;
    }

    private function getDocumentStatistics($title, $dataCollection, callable $criteriaCallback = null)
    {
        $count = is_null($criteriaCallback)
            ? $dataCollection->count()
            : $dataCollection->filter($criteriaCallback)->count();

        return [
            'title' => $title,
            'amount' => $count
        ];
    }

    private function posOrderCriteria()
    {
        return function ($item) {
            return $item['document']['type'] === 'pos-order';
        };
    }

    private function creditNoteCriteria()
    {
        return function ($item) {
            return $item['document']['type'] === 'credit-note';
        };
    }
}
