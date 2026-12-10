<?php

namespace App\Utilities\ZATCA\Tags;

use App\Utilities\ZATCA\Tag;

class InvoiceTotalAmount extends Tag
{
    public function __construct($value)
    {
        parent::__construct(4, $value);
    }
}
