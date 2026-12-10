<?php

namespace Modules\Marketplace\Http\Controllers\Api\V2;

use App\Abstracts\Http\Controller;
use App\Models\Common\Company;
use App\Models\Common\Item;
use Illuminate\Http\Request;
use Modules\Marketplace\Http\Resources\Api\V2\CategoryResource;
use Modules\Marketplace\Http\Resources\Api\V2\ItemsResource;
use Modules\Marketplace\Http\Resources\Vendors\HomePageVendorResource;
use Modules\Marketplace\Models\MarketplaceCategory;

class CategoryController extends Controller
{

    public function index(Request $request)
    {
        $categories=MarketplaceCategory::parent()->get();
        if ($request->has('category_id')){
            $categories=MarketplaceCategory::ofParent($request->category_id)->get();
        }
        return response()->json([
            "success"=>true,
            "code"=> 200,
            "message"=> "success",
            'data'=>[
                'categories'            => CategoryResource::collection($categories),
            ]
        ]);
    }

}
