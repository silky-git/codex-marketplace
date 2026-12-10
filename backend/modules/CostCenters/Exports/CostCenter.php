<?php

namespace Modules\CostCenters\Exports;

use App\Abstracts\Export;
use Modules\CostCenters\Models\CostCenter as ModelsCostCenter;

class CostCenter extends Export
{
    public function title(): string
    {
        return 'Chart_Of_Accounts';
    }

    public function collection()
    {
        $model = ModelsCostCenter::collectForExport($this->ids);

        return $model;
    }

    public function map($model): array
    {
        $model->name = $model->name;

        if ($model->parent_id !== 0) {
            $parent_account = ModelsCostCenter::find($model->parent_id, ['name']);
            $model->parent = $parent_account->name;
            $model->is_sub_account = "TRUE";
        } else {
            $model->parent = '';
            $model->is_sub_account = "FALSE";

        }

        return parent::map($model);
    }

    public function fields(): array
    {
        return [
            'code',
            'name',
            'description',
            'enabled',
            'is_sub_account',
            'parent',
        ];
    }
}
