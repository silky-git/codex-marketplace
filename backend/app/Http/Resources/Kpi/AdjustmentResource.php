<?php

namespace App\Http\Resources\Kpi;

use App\Models\Common\Company;
use App\Models\Common\Item;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Inventory\Models\Warehouse;

class AdjustmentResource extends JsonResource
{

    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $adjustment = $this->adjustment()->where('company_id', $this->company_id)->first();

        return [
            'id' => $this->id,
            'company_id' => $this->company_id,
            'warehouse_id' => $adjustment->warehouse_id,
            'company_name' => Company::find($this->company_id)->name,
            'item_name' => optional(Item::where('id', $this->item_id)->where('company_id', $this->company_id)->first())->name,
            'warehouse_name' => optional(Warehouse::withoutGlobalScope('users')->where('id', $adjustment->warehouse_id)->where('company_id', $this->company_id)->first())->name,
            'business_name' => $adjustment->adjustment_number,
            'type' => 'adjustment',
            'quantity' => $this->adjusted_quantity,
            'reason' => $adjustment->reason,
            'destination' => '',
            'date' => $adjustment->date,
        ];
    }
}
