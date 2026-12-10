<?php
namespace Modules\Zatca\Exceptions;

use Exception;

class ZatcaResponseException extends Exception
{
    // You can add custom properties or methods here if needed
    public $response;

    public function __construct($message, $response = null)
    {
        parent::__construct($message);
        $this->response = $response;
    }
}
