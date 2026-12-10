<?php

namespace Modules\CostCenters\Reports;

use App\Utilities\Date;
use App\Abstracts\Report;
use Akaunting\Apexcharts\Chart;
use Modules\CostCenters\Models\CostCenterLedger;

class CostCenter extends Report
{


    public $default_name = 'cost-centers::general.cost_centers';

    public $category = 'general.accounting';

    public $icon = 'price_change';

    public $tableData = [];


    public $chart_class;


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


    public function setViews()
    {
        parent::setViews();

        $this->views['detail.content.header'] = 'cost-centers::reports.ledger.content.header';
        $this->views['detail.table.header'] = 'cost-centers::reports.ledger.table.header';
        $this->views['detail.table.body'] = 'cost-centers::reports.ledger.table.body';
        $this->views['detail.table.row'] = 'cost-centers::reports.ledger.table.row';
        $this->views['detail.table.footer'] = 'cost-centers::reports.ledger.table.footer';
    }


    public function setData()
    {

        $data = $this->applyFilters(CostCenterLedger::get());


        $i = 0;
        foreach ($data as $key => $value) {
            // $this->tableData[$value->cost_center_id][] = $value;
            $this->tableData[$value->cost_center_id]['name'] = $value->name_with_code;
            $this->tableData[$value->cost_center_id]['record'][$i] = [
                "id" =>  $value->id,
                "company_id" =>  $value->company_id,
                "account_id" =>  $value->account_id,
                "cost_center_id" =>  $value->cost_center_id,
                "ledgerable_type" =>  $value->ledgerable_type,
                "ledgerable_id" =>  $value->ledgerable_id,
                "issued_at" =>  $value->issued_at,
                "entry_type" =>  $value->entry_type,
                "precentage" =>  $value->precentage,
                "credit" =>  $value->credit,
                "debit" =>  $value->debit,
                "reference" =>  $value->reference,
                "notes" =>  $value->notes,
                "description" =>  $value->description,
                "journal_link" =>  $value->journal_link,
                "account_code" =>  $value->account_code,
                "account_name" =>  $value->account_name,
                "name_with_code" =>  $value->name_with_code,
            ];


            if (count($this->tableData[$value->cost_center_id]['record'])  == 1) {
                $this->tableData[$value->cost_center_id]['record'][$i]["balance_debit"] =  $this->tableData[$value->cost_center_id]['record'][$i]["debit"];
                $this->tableData[$value->cost_center_id]['record'][$i]["balance_credit"] =  $this->tableData[$value->cost_center_id]['record'][$i]["credit"];
            } else {
                $this->tableData[$value->cost_center_id]['record'][$i]["balance_debit"] = isset($this->tableData[$value->cost_center_id]['record'][$i - 1]["balance_debit"]) && !empty($this->tableData[$value->cost_center_id]['record'][$i]["debit"]) ? $this->tableData[$value->cost_center_id]['record'][$i - 1]["balance_debit"]  - $this->tableData[$value->cost_center_id]['record'][$i]["credit"] +
                    ($this->tableData[$value->cost_center_id]['record'][$i]["debit"] > $this->tableData[$value->cost_center_id]['record'][$i]["credit"] ? $this->tableData[$value->cost_center_id]['record'][$i]["debit"]  : 0) : 0;

                $this->tableData[$value->cost_center_id]['record'][$i]["balance_credit"] = isset($this->tableData[$value->cost_center_id]['record'][$i - 1]["balance_credit"]) && !empty($this->tableData[$value->cost_center_id]['record'][$i]["credit"]) ? $this->tableData[$value->cost_center_id]['record'][$i - 1]["balance_credit"]  - $this->tableData[$value->cost_center_id]['record'][$i]["debit"] +
                    ($this->tableData[$value->cost_center_id]['record'][$i]["credit"] > $this->tableData[$value->cost_center_id]['record'][$i]["debit"] ? $this->tableData[$value->cost_center_id]['record'][$i]["credit"]  : 0) : 0;
            }



            $i++;
        }


        if (!empty($this->tableData)) {
            $this->chart_class = new Chart();

            $options = [
                'legend' => [
                    'position'      => 'top',
                    'markers' => [
                        'radius'    => '12',
                    ],
                ],

                'yaxis' => [
                    'labels'        => [
                        'formatter' => $this->getFormatLabel(),
                    ],
                ],
                "responsive" => [
                    [
                        "breakpoint" => 480,
                        "options" => [
                            "chart" => [
                                "width" => 200
                            ],
                            "legend" => [
                                "position" => "bottom"
                            ]
                        ]
                    ]
                ]
            ];

            $labels = $this->getLabels();


            $this->chart_class->setType('bar')
                ->setOptions($options)
                ->setLabels(array_column($this->tableData, 'name'))
                ->setColors(["#0017a7", "#11e3ab"]);

            $dataSets = [];

            foreach ($this->tableData as $key => $value) {
                $credit = array_column($value['record'], 'credit');
                $debit = array_column($value['record'], 'debit');

                array_push($dataSets, ["debit" => array_sum($debit), "credit" => array_sum($credit)]);
            }


            $this->chart_class->setDataset(trans("cost-centers::general.debit"), 'column',  array_column($dataSets, 'debit'));
            $this->chart_class->setDataset(trans("cost-centers::general.credit"), 'column',  array_column($dataSets, 'credit'));
        }
    }

    public function setFilters()
    {
        $this->filters = [
            'date' => [
                'start' => Date::today()->subDays(30),
                'end' => Date::today(),
            ],
        ];
    }

    public function setGroupBy()
    {
        $this->group_by = 'cost_center_id';
    }

    public function setSortBy()
    {
        $this->sort_by = [
            'name' => 'asc',
        ];
    }

    public function setColumns()
    {
        $this->columns = [
            'name' => [
                'type' => 'text',
            ]
        ];
    }


    public function getLabels(): array
    {
        return [
            "credit" => "Credit",
            "debit" => "Debit",
        ];
    }
}
