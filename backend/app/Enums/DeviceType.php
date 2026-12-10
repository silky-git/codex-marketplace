<?php

namespace App\Enums;

enum DeviceType: string
{
    case Web = 'web';
    case Terminal = 'terminal';
    case Mobile = 'mobile';
    case Tablet = 'tablet';

    public static function limits(): array
    {
        return [
            self::Mobile->value => "",
            self::Tablet->value => "",
            self::Terminal->value => "",
        ];
    }


    public static function key()
    {
        return "device_limits";
    }

    public static function allCases(): array
    {
        return array_reduce(self::cases(), function ($result, $case) {
            $result[$case->value] = $case->value; 
            return $result;
        }, []);
    }
}
