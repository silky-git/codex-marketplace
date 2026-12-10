<?php

namespace App\Reports;

use App\Utilities\Date;
use App\Abstracts\Report;
use App\Traits\Currencies;
use App\Models\Setting\Tax;
use App\Utilities\Recurring;
use App\Models\Document\Document;
use Illuminate\Support\Facades\DB;
use App\Models\Banking\Transaction;
use App\Models\Document\DocumentItemTax;

use function Clue\StreamFilter\fun;

class TaxSummaryZip extends Report
{
    use Currencies;

    public $default_name = 'reports.tax_summary';

    public $category = 'general.accounting';

    public $icon = 'percent';

    public $type = 'detail';

    public $tableData = [];

    public $chart = false;

    public function setViews()
    {
        parent::setViews();
        $this->views['detail.content.header'] = 'reports.tax_summary_zip.content.header';
        $this->views['detail.table.header'] = 'reports.tax_summary_zip.table.header';
        $this->views['detail.table.body'] = 'reports.tax_summary_zip.table.body';
        $this->views['detail.table.row'] = 'reports.tax_summary_zip.table.row';
        $this->views['detail.table.footer'] = 'reports.tax_summary_zip.table.footer';
    }

    public function setTables()
    {
        // $report_at = $this->getSearchStringValue('report_at');
        // if(!empty($report_at)){
        //     dd($report_at);
        // }

        $this->tables = ["invoice" => trans("reports.sales"), "bill" => trans("reports.purchases")];
    }

    public function setData()
    {
        $documents = $this->query();

        if (!empty($documents)) {

            foreach ($documents as $key => $inv) {
                $this->tableData[$inv->type]["taxes"][] = [
                    "id" => $inv->tax_id,
                    "name" => $inv->tax_name,
                    "vat_amount" => $inv->vat_amount,
                    "tax_rate" => $inv->tax_rate,
                ];
            }
        }
    }

    public function setYear()
    {
        $this->year = $this->getSearchStringValue('year', Date::now()->format("Y-m-d"));
    }


    public function getFields()
    {
        return [];
    }
    public function query()
    {

        $report_at = $this->getSearchStringValue("report_at");
        $customer = $this->getSearchStringValue("customer");
        $vendor = $this->getSearchStringValue("vendor");


        $documents = Document::paid()
            ->select([
                DB::raw('sum(document_item_taxes.amount) as vat_amount'),
                "contact_id",
                "contact_name",
                "contact_tax_number",
                "document_item_taxes.tax_id",
                "documents.type",
                "document_item_taxes.name as tax_name",
                "taxes.rate as tax_rate"
            ])
            ->join("document_item_taxes", "document_item_taxes.document_id", "=", "documents.id")
            ->join("taxes", "taxes.id", "=", "document_item_taxes.tax_id")
            ->groupBy(["documents.type", "document_item_taxes.tax_id"])
            ->when(!empty($report_at) && is_array($report_at), function ($query) use ($report_at) {
                return $query->whereBetween("documents.created_at", $report_at);
            })
            ->when(!empty($report_at) && !is_array($report_at) , function ($query) use ($report_at) {
                return $query->whereDate("documents.created_at", $report_at);
            })
            ->when(!empty($customer), function ($query) use ($customer) {
                return $query->where("contact_id", $customer);
            })
            ->when(!empty($vendor), function ($query) use ($vendor) {
                return $query->where("contact_id", $vendor);
            })
            ->get();
        return $documents;
    }
}
