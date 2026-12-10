<?php

namespace App\Http\Resources\Kpi;

use App\Models\Common\Company;
use App\Models\Common\Item;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Inventory\Models\Warehouse;

class TransferOrderResource extends JsonResource
{

    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $transferOrder = $this->transferOrder()->where('company_id', $this->company_id)->first();

        return [
            'id' => $this->id,
            'company_id' => $this->company_id,
            'warehouse_id' => $transferOrder->source_warehouse_id,
            'company_name' => Company::find($this->company_id)->name,
            'item_name' => optional(Item::where('id', $this->item_id)->where('company_id', $this->company_id)->first())->name,
            'warehouse_name' => optional(Warehouse::withoutGlobalScope('users')->where('id', $transferOrder->source_warehouse_id)->where('company_id', $this->company_id)->first())->name,
            'business_name' => $transferOrder->transfer_order,
            'type' => 'transfer',
            'quantity' => $this->transfer_quantity,
            'reason' => $transferOrder->reason,
            'destination' =>  optional(Warehouse::withoutGlobalScope('users')->where('id', $transferOrder->destination_warehouse_id)->where('company_id', $this->company_id)->first())->name,
            'date' => $transferOrder->date,
        ];
    }
}
