<?php

namespace Modules\Inventory\Exports\Adjustments\Sheets;


use App\Abstracts\Export;
use Modules\Inventory\Models\Adjustment;
use Modules\Inventory\Models\AdjustmentItem;
use Modules\Inventory\Models\AdjustmentItem as Model;

class Items extends Export
{
    public function collection()
    {
        $model = Model::usingSearchString(request('search'));

        if (!empty($this->ids)) {
            $model->whereIn('id', (array) $this->ids);
        }

        return $model->cursor();
    }

    public function map($model): array
    {
        $AdjustmentItemNumber = Adjustment::where('id', $model->adjustment_id)->pluck('adjustment_number')->first();
        $model->AdjustmentItemNumber = $AdjustmentItemNumber;
        $model->item_name = $model->item->name;
        return parent::map($model);

    }

    public function fields(): array
    {
        return [
            'AdjustmentItemNumber',
            'item_name',
           'adjusted_quantity'
        ];
    }

}
