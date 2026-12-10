<?php

namespace Modules\Marketplace\Http\Controllers\Api\V2;

use App\Abstracts\Http\Controller;
use App\Models\Common\Company;
use App\Models\Common\Item;
use Illuminate\Http\Request;
use Modules\Marketplace\Http\Resources\Api\V2\CategoryResource;
use Modules\Marketplace\Http\Resources\Api\V2\ItemsResource;
use Modules\Marketplace\Http\Resources\Api\V2\WichListResource;
use Modules\Marketplace\Http\Resources\Vendors\HomePageVendorResource;
use Modules\Marketplace\Models\MarketplaceCategory;
use Modules\Marketplace\Models\WichList;

class WichListController extends Controller
{
    public function index(){
        $data=WichList::with('item')->get();
        return response()->json([
            "success"=>true,
            "code"=> 200,
            "message"=> "success",
            'data'=>[
                'wish_list'             => WichListResource::collection($data)
            ]
        ]);
    }

    public function store($id){
          $check=WichList::where('company_id',company_id())->where('item_id',$id)->first();
          if ($check){
            $check->delete();
          }else{
              WichList::updateOrCreate(['company_id'=>company_id(),
                  'item_id'=>$id]);
          }
        return response()->json([
            "success"=>true,
            "code"=> 200,
            "message"=> "success",
            'data'=>[]
        ]);
    }
}
