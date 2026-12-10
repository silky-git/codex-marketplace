<?php

namespace App\Http\Controllers;

use App\Abstracts\Http\Controller;
use App\Models\Country;
use Illuminate\Http\Request;


class CountryController extends Controller
{



    public function __invoke(){
        $country=Country::select('id','name')->get();
        return response()->json($country);
    }

    public function countryCities($id){
        $country=Country::findOrFail($id);
        $cities=$country->Cities;
        return response()->json($cities);
    }



}
