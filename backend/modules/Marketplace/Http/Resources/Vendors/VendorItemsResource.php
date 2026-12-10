<?php

namespace Modules\Marketplace\Http\Resources\Vendors;

use App\Models\Common\Media;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Marketplace\Http\Resources\Items\MarketPlaceItemsResource;

class VendorItemsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        $check=\DB::table('contacts')->where('company_id',company_id())->where('customer_company_id',$this->id)->first();
        if ($check){
            $is_contact=true;
        }else{
            $is_contact=false;
        }
        return [
            'id'         => $this->id,
            'image'      => $this->getImage($this->id),
            'email'      => $this->email ?? null,
            'phone'      => $this->phone ?? null,
            'name'       => $this->name,
            'location'   => $this->location ?? null,
            'is_contact' => $is_contact,
            'items'      => MarketPlaceItemsResource::collection($this->itemsAllcompany),
        ];
    }

    public function getImage($id){
        $mediable=\DB::table('mediables')->where('mediable_id',$id)->where('tag','company.logo')->first();

        $picture = Media::withoutGlobalScope('App\Scopes\Company')->find( $mediable->media_id ?? 0);

        if (!empty($picture)) {
            return route("image.get", ["path" => $picture->getDiskPath()]);
        } else {
            return url('/public/img/company.png');
        }
    }

}
