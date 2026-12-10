<?php

namespace Modules\Marketplace\Http\Controllers\Api;

use App\Abstracts\Http\Controller;
use App\Models\Country;
use Modules\Marketplace\Http\Resources\CitiesResource;

class GetAllCitiesController extends Controller
{
    public function __invoke($id)
    {
        $cities = Country::findOrFail($id)->cities;
        return CitiesResource::collection($cities);
    }

}
