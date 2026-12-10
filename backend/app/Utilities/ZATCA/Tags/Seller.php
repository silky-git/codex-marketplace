<?php

namespace App\Utilities\ZATCA\Tags;

use App\Utilities\ZATCA\Tag;

class Seller extends Tag
{
    public function __construct($value)
    {
        parent::__construct(1, $value);
    }
}
