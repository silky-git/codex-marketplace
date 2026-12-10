<?php

namespace App\Utilities\ZATCA\Tags;

use App\Utilities\ZATCA\Tag;

class TaxNumber extends Tag
{
    public function __construct($value)
    {
        parent::__construct(2, $value);
    }
}
