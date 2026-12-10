<?php

namespace Modules\Warehouse\Jobs\Fulfillments;

use App\Abstracts\Job;
use App\Interfaces\Job\ShouldCreate;
use Illuminate\Support\Facades\DB;
use Modules\Warehouse\Enums\DocumentFulfillmentsStatus;
use Modules\Warehouse\Enums\FulfillmentTimelines;

class UpdateShippingFulfillment extends Job implements ShouldCreate
{
    public function __construct($request, public $fulfillment)
    {
        $this->request = $request;
        $this->fulfillment = $fulfillment;
    }

    public function handle(): array
    {
        $result = [
            'success' => false,
            'redirect' => "",
            'message' => "",
            'data' => null
        ];

        DB::beginTransaction();
        try {

            $this->fulfillment->update([
                'delivery_type' => $this->request->delivery_type,
                'carrier' => $this->request->carrier,
                'tracking_number' => $this->request->tracking_number,
                'status' => DocumentFulfillmentsStatus::SHIPPING->value
            ]);

            $this->dispatch(new CreateFulfillmentTimeline(
                (int) $this->fulfillment->id,
                FulfillmentTimelines::END_SHIPPING->value
            ));

            DB::commit();

            $result['success'] = true;
            $result['redirect'] = "";
            $result['message'] = "Success";
        } catch (\Throwable $th) {
            DB::rollback();

            $result['success'] = false;
            $result['redirect'] = "";
            $result['message'] = "";
            $result['error'] = json_encode($th);
        }

        return $result;
    }
}
