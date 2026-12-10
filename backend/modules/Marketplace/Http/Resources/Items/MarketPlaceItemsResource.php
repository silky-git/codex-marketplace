<?php

namespace Modules\Marketplace\Http\Resources\Items;

use App\Models\Common\Media;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;
use Modules\Inventory\Http\Requests\Imports\ItemGroupItem;

class MarketPlaceItemsResource extends JsonResource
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



        return [
            'id'                    =>                   $this->id,
            'name'                  =>                   $this->name,
            'picture'               =>                   $this->getImg($this->id),
            'vendor_name'           =>                   $this->company->name ?? '',
            'price'                 =>                   $this->sale_price ?? 0,
            'tax_id'                =>                   $this->taxesData,
            'discount'              =>                   '',
            'tax_data'              =>                   $this->mtaxesData,
            'item_group'            =>                   $type,
            'item_group_id'         =>                   $group->item_group_id ?? 0,
        ];
    }
    public function getImg($id){
        $mediable=\DB::table('mediables')->where('mediable_id',$id)->where('tag','picture')->first();

        $picture = Media::withoutGlobalScope('App\Scopes\Company')->find($mediable->media_id ?? 0);

        if (!empty($picture)) {
            return route("image.get", ["path" => $picture->getDiskPath()]);
        } else {
            return url('/modules/Pos/Resources/assets/img/item-placeholder.png');
        }
    }
}
