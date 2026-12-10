<?php

namespace App\Exports\Common;


use App\Http\Resources\Common\ItemRedorderLevelViewResource;
use App\Models\Common\Item;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;


class ItemRedorderLevelExport implements FromView
{
    public $company_id;
    public $item_ids;
    public function __construct($company_id,$items_ids)
    {
        $this->company_id=$company_id;
        $this->items_ids=$items_ids;
    }


    public function view(): View
    {
        $invetory_items=\Modules\Inventory\Models\Item::withoutGlobalScope('App\Scopes\Company')->whereIn('item_id',$this->items_ids)->get();
        foreach ($invetory_items as $key=>$one){
            if ($one->opening_stock > $one->reorder_level){
                unset($invetory_items[$key]);
            }
        }

        $data=ItemRedorderLevelViewResource::collection($invetory_items);
        return view('index', [
            'items' =>$data
        ]);
    }

}
