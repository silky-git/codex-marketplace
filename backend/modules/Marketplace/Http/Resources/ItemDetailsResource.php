<?php

namespace Modules\Marketplace\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;
use App\Models\Common\Item;

class ItemDetailsResource extends JsonResource
{

    public function toArray($request)
    {
        return [
            'id'                        => $this->id,
            'name'                      => $this->name,
            'vendor_name'               => $this->company->name,
            'quantity'                  => $this->quantity ?? 0,
            'billing_price'             => $this->price ?? 0,
            'picture'                   => $this->tempImage(),
            'item_id'                   => $this->item_id,
            'tax_data'                  => $this->mtaxesData,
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

    public function tempImage(){
        $items_ids = Item::withoutGlobalScope('App\Scopes\Company')->name($this->name)->pluck('id')->first();

         $mediable=\DB::table('mediables')->where('mediable_id',$items_ids)->where('tag','picture')->first();
        //  dd($mediable);
        $picture = \App\Models\Common\Media::withoutGlobalScope('App\Scopes\Company')->find($mediable->media_id ?? 0);

        if (!empty($picture)) {
            return route("image.get", ["path" => $picture->getDiskPath()]);
        } else {
            return url('/modules/Pos/Resources/assets/img/item-placeholder.png');
        }
    }

}
