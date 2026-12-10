<?php

namespace Modules\Inventory\Exceptions;

use Exception;
use Illuminate\Support\Facades\Log;

class LocationCheckException extends Exception
{
    public function __construct(public $message,public $code = 403)
    {
        Log::error('location check exception');
        Log::error($message);
        Log::error($code);
    }

    public static function message($message,$status = 403)
    {
        return (new static($message,$status));
    }

    public function render($request)
    {
        if (($request->isApi() || $request->is((int)request()->segment(1) . '/api/*'))){
            return response()->json([
                "success" => false,
                "code" => $this->getCode(),
                "data" => null,
                'message' => $this->getMessage(),
            ], $this->getCode());
        }
        flash($this->getMessage(),'warning');
        abort($this->getCode(),$this->getMessage());
    }
}
