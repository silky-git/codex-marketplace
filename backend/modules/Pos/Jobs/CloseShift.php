<?php

namespace Modules\Pos\Jobs;

use App\Abstracts\Job;
use App\Interfaces\Job\ShouldUpdate;
use Modules\Pos\Models\CashRegister;
use Modules\Pos\Models\RestaurantTable;

class CloseShift extends Job implements ShouldUpdate
{
    public function handle()
    {
        // $this->authorize();  disabled not fully implemented

        \DB::transaction(function () {
            $this->model->update([
                'status' => CashRegister::STATUS_CLOSE,
                'closing_amount' => CashRegister::getCurrentShift()->total_close_amount,
                'closed_at' => now(),
                'closing_notes' => $this->request->get('closing_notes'),
            ]);
        });

        return $this->model;
    }

    /**
     * Determine if this action is applicable.
     *
     * @return void
     */
    public function authorize()
    {
        if (setting('company.main_company_category') == "F&B") {
            // Check if any table has a status of "busy"
            $busyTables = RestaurantTable::get()->filter(function ($table) {
                return $table->status === 'busy';
            });

            if ($busyTables->isNotEmpty()) {
                $message = trans('messages.warning.busy_tables');
                throw new \Exception($message);
            }
        }
    }
}
