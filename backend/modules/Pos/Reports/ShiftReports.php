<?php

namespace Modules\Pos\Reports;

use App\Abstracts\Report;
use App\Models\Auth\User;
use App\Models\Common\Company;
use App\Models\Document\Document;
use Illuminate\Support\Str;
use Modules\DoubleEntry\Models\Account;
use Modules\Inventory\Models\Warehouse;
use Modules\Pos\Models\CashRegister;

class ShiftReports extends Report
{
    public $default_name = 'pos::cash_registers.name';

    public $category = 'general.accounting';

    public $icon = 'balance';

    public $opening_balances = [];

    public $columns = [];

    public $tableData = [];

    public function getGrandTotal()
    {
        return trans('general.na');
    }

    public function setViews()
    {
        parent::setViews();
        $this->views['detail.table.header'] = 'reports.shift_reports.table.header';
        $this->views['detail.table.body'] = 'reports.shift_reports.table.body';
        $this->views['detail.table.footer'] = 'reports.shift_reports.table.footer';

    }

    public function setData()
    {
        $data = $this->applyFilters(CashRegister::get());

        foreach ($data as $key => $value) {
            $this->tableData[$value->id]['company'] = Company::where('id', $value->company_id)->first()->name;
            $this->tableData[$value->id]['user'] = optional(User::where('id', $value->user_id)->first())->name;
            $this->tableData[$value->id]['status'] = $value->status;
            $this->tableData[$value->id]['closed_at'] = $value->closed_at;
            $this->tableData[$value->id]['warehouse'] = Warehouse::where('id', $value->warehouse_id)->first()->name;
            $this->tableData[$value->id]['closing_amount'] = $value->closing_amount;
            $this->tableData[$value->id]['closing_notes'] = $value->closing_notes;
        }

        return $this->tableData;
    }


    public function setDates()
    {
        $this->setColumns();
    }

    public function setColumns()
    {
        $this->columns[1] = trans('general.company');
        $this->columns[2] = trans('general.user');
        $this->columns[3] = trans('general.status');
        $this->columns[4] = trans('general.closed_at');
        $this->columns[5] = trans('general.warehouse');
        $this->columns[6] = trans('general.closing_amount');
        $this->columns[7] = trans('general.closing_notes');
        $this->columns[7] = trans('general.transactions');

        $this->dates = $this->columns;
    }

    public function setColumnWidth()
    {
        $this->column_name_width = 'w-1/12 col-2';
        $this->column_value_width = 'w-2/12 col-2';
    }

}
