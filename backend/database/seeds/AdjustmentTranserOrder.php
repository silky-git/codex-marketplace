<?php

namespace Database\Seeds;

use Illuminate\Database\Seeder;
use Modules\Inventory\Models\Adjustment;
use Modules\Inventory\Models\AdjustmentItem;

class AdjustmentTranserOrder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $company_id = $this->command->argument('company');
        $adjustmentItems = AdjustmentItem::with('adjustment')->where('company_id', $company_id)->get();

        foreach($adjustmentItems as $adjustmentItem){
            $adjustment = $adjustmentItem->adjustment()->where('company_id', $company_id)->first();

            
        }
    }
}
