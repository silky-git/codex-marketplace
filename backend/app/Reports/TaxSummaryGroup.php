<?php

namespace App\Reports;

use Carbon\Carbon;
use App\Abstracts\Report;
use App\Traits\Currencies;
use App\Models\Setting\Tax;
use App\Utilities\Recurring;
use App\Models\Document\Document;


use Illuminate\Support\Facades\DB;
use App\Models\Banking\Transaction;
use function Clue\StreamFilter\fun;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Document\DocumentTotal;
use App\Utilities\Export as ExportHelper;
use App\Reports\Export\TaxSummaryGroup as Export;

class TaxSummaryGroup extends Report
{

    use Currencies;

    public $default_name = 'reports.tax_summary';

    public $category = 'general.accounting';

    public $icon = 'percent';

    public $type = 'detail';

    public $tableData = [];

    public $chart = false;

    public $date_range = "";

    public function setViews()
    {
        parent::setViews();
        $this->views['show'] = 'reports.tax_summary_group.show';

        // dd($this->views);
    }
    public function setData()
    {
        $last_mont_first = Carbon::now()->subMonth()->startOfMonth()->format('Y-m-d');
        $this_month_end = Carbon::now()->endOfMonth()->format('Y-m-d');



        $report_date = $this->getSearchStringValue("report_at");

        //if $report_at is empty then set last month first day and this month last day
        if (empty($report_date)) {
            $report_date = [$last_mont_first, $this_month_end];
        }

        //if $report_at is not array then convert it to array
        $report_at = !is_array($report_date) ? [$report_date] : $report_date;

        //if report_at element is only one then add another element to array
        $report_at = count($report_at) == 1 ? [$report_at[0], $report_at[0]] : $report_at;

        $this->date_range = $report_at;

        $document_types = $this->getSearchStringValue("type");

        //check if document_types is empty then set default value
        if (empty($document_types)) {
            $document_types = ["bill", "invoice", "pos-order"];
        }

        //if document_types is not array then convert it to array
        $document_types = !is_array($document_types) ? [$document_types] : $document_types;

        $documents = Document::whereIn("status", ["paid", "processed"])
            ->select([
                "taxes.name",
                'taxes.id as tax_id',
                'taxes.rate',
                'documents.type',
                DB::raw('SUM(document_item_taxes.amount) as amount'),
                DB::raw('SUM(documents.amount) as total_with_tax')
            ])
            ->join("document_item_taxes", "document_item_taxes.document_id", "=", "documents.id")
            ->join("taxes", "taxes.id", "=", "document_item_taxes.tax_id")
            ->whereIn("documents.type", $document_types)
            ->when(!empty($report_at) && is_array($report_at), function ($query) use ($report_at) {
                return $query->whereBetween("documents.created_at", $report_at);
            })
            ->groupBy("documents.type", "document_item_taxes.tax_id")
            ->get()
            ->map(function($item){
                $item->total_without_tax = $item->total_with_tax - $item->amount;
                return $item;
            })
            ->toArray();

           


        if (!empty($documents)) {

            foreach ($documents as $key => $doc) {

                $type = in_array($doc['type'], ["invoice", "pos-order"]) ? "sales_tax" : "purchase_tax";
                $tax_id = $doc['tax_id'];
                if (!isset($this->tableData[$type][$tax_id])) {
                    $this->tableData[$type][$tax_id]['amount'] = 0;
                    $this->tableData[$type][$tax_id]['total_without_tax'] = 0;
                    $this->tableData[$type][$tax_id] = [
                        'type' => $type,
                        'name' => $doc['name'],
                        'amount' => 0,
                        'total_without_tax' => 0,
                    ];
                }
                $this->tableData[$type][$tax_id]['amount'] += $doc['amount'];
                $this->tableData[$type][$tax_id]['total_without_tax'] += $doc['total_without_tax'];
            }
        }
    }

    public function export()
    {
        return Excel::download(new Export($this->tableData), trans("demo.reports.tax_report_report_by_grouped") . '.xlsx');
    }

    public function exportDataForm()
    {

        $rtn = [];
        foreach ($this->tableData as $key => $val) {

            $i = 0;
            foreach ($val as $k => $v) {
                $tax_name = json_decode($v['name'], true);
                $tax_name = is_array($tax_name) ? $tax_name : [];
                $tax_name = $tax_name[app()->getLocale()] ?? reset($tax_name);

                $rtn[$key][] = [
                    'type' => trans('demo.reports.' . $key),
                    'name' => $tax_name,
                    'amount' => $v['amount'],
                    'total_without_tax' => $v['total_without_tax'],
                ];


            }
        }

        return $rtn;
    }
}
