<?php

namespace Modules\Marketplace\Http\Controllers\Api\V2;

use App\Abstracts\Http\Controller;
use App\Models\Common\Company;
use Illuminate\Http\Request;
use Modules\Marketplace\Http\Resources\Vendors\HomePageVendorResource;

class VendorsController extends Controller
{

    public function index(Request $request)
    {

        $query = Company::allvendors();

        $query->where('enabled', 1);

        if ($request->has('is_featured')) {
            $query->where('is_featured', $request->boolean('is_featured'));
        }

        $vendors = $query->get();

        return response()->json([
            "success"=>true,
            "code"=> 200,
            "message"=> "success",
            'data'=>[
                'vendors'                       => HomePageVendorResource::collection($vendors),
            ]
        ]);
    }

}
