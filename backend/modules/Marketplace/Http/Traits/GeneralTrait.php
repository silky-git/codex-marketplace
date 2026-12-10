<?php
namespace Modules\Marketplace\Http\Traits;

trait GeneralTrait {

    public function successResponse($data,$code,$msg){

        return response()->json([
            "success"       =>  true,
            "code"          =>  $code ?? 200,
            "message"       =>  $msg  ?? "Created Successfully",
            'data'          =>  $data ?? []
        ]);

    }

    public function errorResponse($data ,$code,$msg){

        return response()->json([
            "success"       =>      false,
            "code"          =>      $code ?? 200,
            "message"       =>      $msg  ?? "error",
            'data'          =>      $data ?? []
        ]);

    }

}
