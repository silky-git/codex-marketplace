<?php

namespace Modules\Salesperson\Reports;

use Akaunting\Apexcharts\Chart as Apexcharts;
use App\Abstracts\Report;
use App\Utilities\Date;
use Modules\Salesperson\Models\Salesperson as Model;

class InvoiceAmount extends Report
{
    public $default_name = 'salesperson::general.reports.name.invoice_amount';

    public $category = 'salesperson::general.name';

    public $icon = 'person_pin';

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

    public function setViews()
    {
        parent::setViews();
        $this->views['detail.table.footer'] = 'salesperson::reports.detail.table.footer';
        $this->views['detail.table.row'] = 'salesperson::reports.detail.table.row';
        $this->views['summary.table.body'] = 'salesperson::reports.summary.table.body';
        $this->views['summary.table.row'] = 'salesperson::reports.summary.table.row';
    }

    public function setTables()
    {
        $this->tables = [
            'employee' => trans_choice('employees::general.name', 2),
        ];
    }

    public function getBarChart($table_key)
    {
        $chart = new Apexcharts();

        if (empty($this->chart)) {
            return $chart;
        }

        $end_date = $this->getFormattedDate(Date::now());

        foreach ($this->footer_totals[$table_key] as $key => $value) {
            $last_date = $this->getFormattedDate(Date::parse($key)->subMonth());

            if (strpos($last_date, 'Dec') !== false) {
                continue;
            }

            $this->footer_totals[$table_key][$key] += $this->footer_totals[$table_key][$last_date] ?? 0;

            if ($key == $end_date) {
                break;
            }
        }

        $options = !empty($this->chart[$table_key]) ? $this->chart[$table_key]['bar'] : $this->chart['bar'];

        $chart->setType('bar')
            ->setOptions($options)
            ->setLabels(array_values($this->dates))
            ->setDataset($this->tables[$table_key], 'column', array_values($this->footer_totals[$table_key]));

        return $chart;
    }

    public function setData()
    {
        $salespersons = Model::where('position_id', setting('salesperson.default_position'))->collect();

        if (! $salespersons->count()) {
            return;
        }

        foreach ($salespersons as $salesperson) {
            $document_status = $salesperson->document->status;

            if ($document_status == 'draft' || $document_status == 'canceled') {
                break;
            }

            $date = $this->getFormattedDate(Date::parse($salesperson->created_at));

            if (empty($date)) {
                continue;
            }

            $employee = $this->row_values['employee'][$salesperson->employee->contact->name];
            if (array_key_exists($date, $employee)) {
                $employee[$date] += $salesperson->document->amount;
            }

            $footer_employee = $this->footer_totals['employee'];
            if (array_key_exists($date, $footer_employee)) {
                $footer_employee[$date] += $salesperson->document->amount;
            }
        }
    }
}
