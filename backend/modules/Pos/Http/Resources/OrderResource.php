<?php

namespace Modules\Pos\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Pos\Http\Resources\OrderReturnItemResource;

class OrderResource extends JsonResource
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
            'id'                => $this->id,
            'invoice_number'    => $this->document_number,
            'company_id'        => $this->company_id,
            'currency_code'     => $this->currency_code,
            'currency_rate'     => $this->currency_rate,
            'issued_at'         => Carbon::parse($this->issued_at)->format('Y-m-d H:i'),
            'customer_id'       => $this->contact?->id,
            'customer'          => $this->contact?->name,
            'items'             => OrderReturnItemResource::collection($this->items),
            'totals'            => TotalResource::collection($this->whenLoaded("totals")),
            'total'             =>  $this->amount,
            'transactions'      => $this->transactions,
            "table_number"      => $this->key_value_options["table_number"] ?? null,
            "order_type"      => $this->key_value_options["order_type"] ?? null,
            "order_options"      => $this->key_value_options,
            'due_amount'       => $this->due_amount,
            'discount_amount'       => $this->discount_amount,
            'total_tax_amount'             => $this->total_tax_amount,
            // 'permissions'      => user_permissions()->where('name','LIKE', '%pos-orders%')->get()
        ];
    }
}
