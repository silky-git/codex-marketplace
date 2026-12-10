<?php

namespace Modules\Marketplace\Http\Resources;

use App\Models\Common\Company;
use Illuminate\Http\Resources\Json\JsonResource;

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
        $company = Company::withoutGlobalScope('App\Scopes\Company')->find($this->company_id);
        return [
            "id"            =>              $this->id,
            "company_id"    =>              $this->company_id,
            "document_number"    =>              $this->document_number,
            "status"        =>              $this->status,
            "error"         =>              null,
            "created_at"    =>              $this->created_at,
            "vendor_name"   =>              $company->name,
            "billing_total" =>              $this->amount,
            "items"         =>              ItemOrderResource::collection($this->items),
        ];
    }
}
