<?php

namespace Modules\Marketplace\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;
use Modules\Marketplace\Models\Address;

class UserCartItemResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        $group=\Modules\Inventory\Models\ItemGroupItem::allCompanies()->where('item_id','=',$this->id)->first();
        if ($group){
            $type=true;
        }else{
            $type=false;
        }
        if ($this->pivot->address_id!=null){
            $address=new AddressResource(Address::find($this->pivot->address_id));
        }else{
            $address=null;
        }
        return [
            'id'                    =>                   $this->id,
            'name'                  =>                   $this->name,
            'picture'               =>                   $this->getImg($this->id),
            'vendor_name'           =>                   $this->company->name ?? '',
            'price'                 =>                   $this->sale_price  ?? 0,
            'quantity'              =>                   $this->pivot->quantity,
            'item_group'            =>                   $type,
            'item_group_id'         =>                   $group->item_group_id ?? 0,
            'tax_data'              =>                   $this->mtaxesData,
            'minimum_quantity'      =>                   $this->minimum_quantity ?? 1,
            'maximum_quantity'      =>                   $this->maximum_quantity ?? 200,
            'address'               =>                   $address,

        ];
    }

    public function getImg($id){
        $mediable=\DB::table('mediables')->where('mediable_id',$id)->where('tag','picture')->first();
      //  dd($mediable);
        $picture = \App\Models\Common\Media::withoutGlobalScope('App\Scopes\Company')->find($mediable->media_id ?? 0);

        if (!empty($picture)) {
            return route("image.get", ["path" => $picture->getDiskPath()]);
        } else {
            return url('/modules/Pos/Resources/assets/img/item-placeholder.png');
        }
    }
}
