<?php

namespace App\Http\Controllers\Api\Common;

use Illuminate\Http\Request;
use App\Abstracts\Http\ApiController;
use Illuminate\Support\Facades\Storage;

class ImageController extends ApiController
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $image = Storage::get($request->img);
        return response($image, 200)->header('Content-Type', Storage::getMimeType($path));
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($path)
    {
        if (Storage::disk('uploads')->exists($path)) {
            $image = storage_path("app/uploads/" . $path);
            return response()->file($image);
        }

        $rtn =  public_path('img/item-placeholder.png');
        return response()->file($rtn);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
