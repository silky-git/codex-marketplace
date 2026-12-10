<?php

namespace Modules\Pos\Http\Resources;

use DateTime;
use Carbon\Carbon;
use BaconQrCode\Encoder\QrCode;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Pos\Http\Resources\ReceiptDateiledItemResource;
use SimpleSoftwareIO\QrCode\Facades\QrCode as FacadesQrCode;
use Modules\Pos\Http\Resources\ResciptItemMadaCallBackResource;
use App\Models\Auth\User;
use Modules\Pos\Models\CashRegister;


class ReceiptDateiledResource extends JsonResource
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

        $warehouse_name = CashRegister::getCurrentShift();

        $warehouse_name = !empty($warehouse_name) ? $warehouse_name->warehouse->name : '';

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

        $remaining_amount = $this->amount - $this->paid;
        if ($remaining_amount < 0) {
            $remaining_amount = 0;
        }

        return [
            'logo'                  =>        $this->company->image_url,
            'logo_64'               =>        $this->company->image_base64,
            'company_name'          =>        company()->name ?? '',
            'company_phone'         =>        company()->phone ?? '',
            'company_cr_number'         =>        company()->cr_number ?? '',
            'barcode'               =>        $this->barcode,
            'document_number'       =>        $this->document_number,
            "notes"                 =>        $this->notes ?? '',
            "footer" => $this->footer ?? "",
            'issued_at_time'        =>        $this->issued_at->format('h:i:s A'),
            'issued_at_date'        =>        $this->issued_at->format('d M Y'),
            'customer_tax_number'   =>        company()->tax_number, //this is the company tax number don't change it key because it's used in the receipt mobile app
            'items'                 =>        $items,
            'payment_method'        =>        'cache',
            'total_quantity'        =>        $this->items->sum('quantity'),
            'sub_total'             =>        $totals['sub_total'].$this->currency_code,
            'discount'              =>        $discount_amount,
            'discount_rate'         =>        $discountRate,
            'taxes'                 =>        $taxs,
            'total'                 =>        $this->amount,
            'comany_city'           =>        company()->city,
            'company_address'       =>        company()->address,
            'qr_code'               =>        $this->ZATCAQrCodeString,
            'print_time'            =>        Carbon::now()->toDateTimeString(),
            'mada_callback'         =>        $mada_callback,
            'transaction'           =>        $this->transactions()->get(),
            "served_by"             =>        User::where('id', $this->created_by)->pluck('name')->first() ?? __('pos::pos.cashier'),
            'balance_due'               =>    $remaining_amount,
            "transfer_reference"     =>        $this->transactions()->where('type', 'income')->where('payment_method', 'offline-payments.bank_transfer.2')->pluck('reference')->first(),
            "customer_address" => setting('pos.general.display_customer_address') ? optional($this->contact)->address : "",
            "customer_name" => setting('pos.general.display_customer_name') ? optional($this->contact)->name : "",
            "cus_tax_number" => setting('pos.general.display_customer_tax_number') ? optional($this->contact)->tax_number : "", //this is the customer tax number
            "warehouse_name" => $warehouse_name,
            "show_company_logo" => in_array(setting('pos.general.show_logo_in_receipt',0), [1, '1', true, 'true']) ? true : false,
            'visitors'                 =>        $this->itbaVisitors ?? [],
            'vehicles'                 =>        $this->itbaVehicles ?? [],
        ];
    }
}
