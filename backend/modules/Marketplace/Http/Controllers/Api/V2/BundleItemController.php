<?php

namespace Modules\Marketplace\Http\Controllers\Api\V2;

use App\Abstracts\Http\Controller;
use Illuminate\Http\Request;
use Modules\Inventory\Models\Bundle;
use Modules\Marketplace\Http\Resources\Api\V2\BundleItemResource;
use Modules\Marketplace\Http\Resources\Api\V2\ItemsResource;
use function view;

class BundleItemController extends Controller
{

    public function index()
    {
        $bundle=Bundle::withoutGlobalScope('App\Scopes\Company')->get();
        $data=BundleItemResource::collection($bundle);
        return response()->json([
            "success"=>true,
            "code"=> 200,
            "message"=> "success",
            'data'=>[
                'bundles'            => $data,
            ]
        ]);
    }


    public function create()
    {
        return view('marketplace::create');
    }


    public function store(Request $request)
    {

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

    }


    public function destroy($id)
    {

    }
}
