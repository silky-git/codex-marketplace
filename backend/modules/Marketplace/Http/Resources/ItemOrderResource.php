<?php

namespace Modules\Marketplace\Http\Resources;

use App\Scopes\Company;
use App\Models\Common\Media;
use Illuminate\Http\Resources\Json\JsonResource;

class ItemOrderResource extends JsonResource
{
    /**
     * Transform the resource collection into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        $mediable=\DB::table('mediables')->where('mediable_id',$this->id)->where('tag','picture')->first();


        return [
            'id' => $this->id,
            'name' => $this->name,
            'picture' =>$this->getImg($this->id),
            'tax_data'              =>                   $this->mtaxesData,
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
