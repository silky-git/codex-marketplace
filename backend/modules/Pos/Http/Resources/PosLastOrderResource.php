<?php

namespace Modules\Pos\Http\Resources;

use DateTime;
use Carbon\Carbon;
use BaconQrCode\Encoder\QrCode;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Pos\Http\Resources\ReceiptDateiledItemResource;
use SimpleSoftwareIO\QrCode\Facades\QrCode as FacadesQrCode;
use Modules\Pos\Http\Resources\ResciptItemMadaCallBackResource;

class PosLastOrderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        $items=ReceiptDateiledItemResource::collection($this->items);
        $totals=[];
        $taxs=[];

        foreach($this->totals_sorted as $order_total)
        {
            $totals[$order_total->code]=$order_total->amount;
        }

        foreach($this->totals_sorted as $tax)
        {
           if($tax->code=='tax'){
              array_push($taxs,$tax);
           }
        }
        $setting =setting();
        if($this->transactions){
            $mada_callback =ResciptItemMadaCallBackResource::collection($this->transactions()->isdocument()->get());
        }else{
            $mada_callback =[];
        }

        if ($this->discount) {
            $dis_amount=$this->totals->where('code', 'discount')->sum('amount');
            $discount_amount =$dis_amount . $this->currency_code;
            $discountRate = $this->discount;
        } else {
            $discount_amount = '0'. $this->currency_code;
            $discountRate = 0;
        }

        //get payment methods from document transactions
        $payment_method = $this->transactions->map(function ($trans){
            return [
                "id" => $trans->id,
                "type" => $trans->type,
                "amount" => $trans->amount,
                "payment_method" => 
                    (strpos($trans->payment_method, 'offline-payment') === 0) ?
                        trans("super-reports.".$trans->payment_method) :
                        $trans->payment_method,
            ];
        });

        return [
            'logo'                  =>        company()->image_url,
            'company_name'          =>        company()->name ?? '',
            'customer_tax_number'   =>        company()->tax_number,
            'company_phone'         =>        company()->phone ?? '',
            'document_number'       =>        $this->document_number,
            'issued_at_time'        =>        $this->issued_at->format('h:i:s A'),
            'issued_at_date'        =>        $this->issued_at->format('d M Y'),
            'items'                 =>        $items,
            'items_quantity'                 =>   count($items),
            'payment_method'        =>        $payment_method,
            'total'                 =>        round($this->amount,2),
            'comany_city'           =>        company()->city,
            'company_address'       =>        company()->address,
            'qr_code'               =>        $this->ZATCAQrCodeString,
            "totals"               =>        TotalResource::collection($this->totals),
        ];
    }
}
