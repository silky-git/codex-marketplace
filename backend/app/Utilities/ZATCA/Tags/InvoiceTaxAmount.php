<?php

namespace App\Utilities\ZATCA\Tags;

use App\Utilities\ZATCA\Tag;

class InvoiceTaxAmount extends Tag
{
    public function __construct($value)
    {
        parent::__construct(5, $value);
    }
}
