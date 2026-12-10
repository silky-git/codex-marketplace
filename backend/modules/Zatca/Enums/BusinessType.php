<?php

namespace Modules\Zatca\Enums;

class BusinessType
{
    const SIMPLIFIED = '0100';
    const STANDARD = '1000';
    const ALL = '1100';


    public static function getBusinessType(): array
    {
        return [
            self::SIMPLIFIED => "Business to Consumer (B2C) invoices",
            self::STANDARD => 'Business to Business (B2B) invoices',
            self::ALL => 'Both B2B and B2C invoices',
        ];
    }
}
