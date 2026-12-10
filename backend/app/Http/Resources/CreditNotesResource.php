<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CreditNotesResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'                 => $this->id,
            'uuid'               => $this->uuid,
            'type'               => $this->type,
            'document_number'    => $this->document_number,
            'order_number'       => $this->order_number,
            'status'             => $this->status,
            'status_label'       => $this->status_label,

            'issued_at'          => $this->issued_at ? $this->issued_at->toIso8601String() : null,
            'due_at'             => $this->due_at ? $this->due_at->toIso8601String() : null,

            'amount'             => (double) $this->amount,
            'amount_without_tax' => (double) $this->amount_without_tax,
            'total_tax_amount'   => (double) $this->total_tax_amount,
            'discount'           => $this->discount,
            'paid'               => (double) $this->paid,

            'currency_code'      => $this->currency_code,
            'currency_rate'      => (double) $this->currency_rate,

            'contact_id'         => $this->contact_id,
            'contact_name'       => $this->contact_name,
            'contact_email'      => $this->contact_email,
            'contact_phone'      => $this->contact_phone,
            'contact'            => $this->whenLoaded('contact'),

            'transactions' => $this->whenLoaded('transactions', function() {
                return $this->transactions->map(function($transaction) {
                    return [
                        'id'             => $transaction->id,
                        'type'           => $transaction->type,
                        'number'         => $transaction->number,
                        'amount'         => (double) $transaction->amount,
                        'paid_at'        => $transaction->paid_at,
                        'payment_method' => $transaction->payment_method,
                        'reference'      => $transaction->reference,
                    ];
                });
            }),

            'items' => $this->whenLoaded('items', function() {
                return $this->items->map(function($item) {
                    return [
                        'id'          => $item->id,
                        'item_id'     => $item->item_id,
                        'name'        => $item->name,
                        'quantity'    => (double) $item->quantity,
                        'price'       => (double) $item->price,
                        'total'       => (double) $item->total,
                        'description' => $item->description,
                    ];
                });
            }),

            'totals' => $this->whenLoaded('totals', function() {
                return $this->totals->map(function($total) {
                    return [
                        'id'     => $total->id,
                        'code'   => $total->code,
                        'name'   => $total->name,
                        'amount' => (double) $total->amount,
                        'title'  => $total->title,
                    ];
                });
            }),

            'notes'       => $this->notes,
            'footer'      => $this->footer,
            'created_at'  => $this->created_at ? $this->created_at->toIso8601String() : null,
            'updated_at'  => $this->updated_at ? $this->updated_at->toIso8601String() : null,
        ];
    }
}
