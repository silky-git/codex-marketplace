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

class HomeController extends Controller
{

    public function index()
    {
        $popular_Categories=MarketplaceCategory::parent()->take(4)->get();
        $new_arrival=Item::allCompanies()->enabled()->vendor()->take(8)->get();
        $recommended_item=Item::allCompanies()->enabled()->inRandomOrder()->vendor()->take(8)->get();
        $vendors=Company::allvendors()->get();
        return response()->json([
            "success"=>true,
            "code"=> 200,
            "message"=> "success",
            'data'=>[
                'popular_categories'            => CategoryResource::collection($popular_Categories),
                'new_arrival'                   => ItemsResource::collection($new_arrival),
                'vendors'                       => HomePageVendorResource::collection($vendors),
                'recommended_items'             => ItemsResource::collection($recommended_item)
            ]
        ]);
    }


    public function create()
    {
        return view('marketplace::create');
    }

    public function store(Request $request)
    {
        //
    }


    public function show($id)
    {
        return view('marketplace::show');
    }

    public function edit($id)
    {
        return view('marketplace::edit');
    }


    public function update(Request $request, $id)
    {
        //
    }


    public function destroy($id)
    {
        //
    }
}
