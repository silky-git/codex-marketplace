<?php

namespace Modules\Pos\Http\Resources;

use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Pos\Http\Resources\OrderReturnItemResource;

class SellReturnOrder extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'invoice_id'            => $this->id,
            'document_number'       => $this->document_number,
            'company_id'            => $this->company_id,
            "amount"                => $this->amount,
            "discount"              => collect($this->totals)->where("code", "discount")->pluck("amount")->first(),

            'currency_code'         => $this->currency_code,
            'currency_rate'         => $this->currency_rate,
            'date'                  => Carbon::parse($this->issued_at)->format('Y-m-d H:i'),
            "issued_at"             => date('Y-m-d h:i:s', strtotime($this->issued_at)),

            'served_by'             => Auth::user($this->created_by)->name,
            'contact_id'            => $this->contact?->id,
            'contact_name'          => $this->contact?->name,
            'items'                 => OrderReturnItemResource::collection($this->items),
            'totals'                => TotalResource::collection($this->whenLoaded("totals")),
            'transactions'          => $this->transactions,
            
        ];
    }
}
