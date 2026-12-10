<?php

namespace Modules\Marketplace\Http\Resources;

use App\Models\Common\Company;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\URL;
use Spatie\Activitylog\Models\Activity;

class OrderTrackingDetailsResource extends JsonResource
{

    public function toArray($request)
    {
        $company = Company::withoutGlobalScope('App\Scopes\Company')->find($this->company_id);
        return [
            "id"                    =>  $this->id,
            "vendor_name"   =>          $company->name,
            "created_at"            =>  $this->issued_at,
            "billing_subtotal"      =>  $this->amount,
            "billing_total"         =>  $this->amount,
            "TAX"                   =>  0,
            "billing_country"       =>  $this->contact_country,
            "billing_city"          =>  $this->contact_city,
            "billing_neighborhood"  =>  $this->contact_state,
            "billing_street"        =>  $this->contact_address,
            "billing_line1"         =>  $this->contact_address,
            "billing_line2"         =>  $this->contact_address,
            'discount'              =>  0,
            'shipping'              =>  0,
            "status"                =>  $this->status,

            "current_tracking_status" => $this->current_tracking_status,
            "due_at"                =>  $this->due_at,
            "contact_phone"         =>  $this->contact_phone,
            "contact_email"         =>  $this->contact_email,
            "payment_method"        =>  'cash',
            "items"                 =>  ItemDetailsResource::collection($this->items),
            "track_url"             =>  url('order-tracking/' . encrypt($this->id)),
            "activity_logs"         =>  $this->activity_logs,
        ];
    }


}
