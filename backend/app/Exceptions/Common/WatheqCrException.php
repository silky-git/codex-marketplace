<?php

namespace App\Exceptions\Common;

use Exception;

class WatheqCrException extends Exception
{
    protected $message;
    protected $code = 422;

    public function __construct($msg = null)
    {
        $this->message = $msg ?? __('messages.error.crInvalid');
    }
}
