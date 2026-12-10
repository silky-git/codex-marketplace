<?php

use App\Utilities\Money;
use Akaunting\Money\Currency;
use App\Models\Setting\Currency as SettingCurrency;

if (!function_exists('currency')) {
     /**
     * takes a currency, parse it and return it as Akaunting\Money\Currency type
     * @param string $currency
     * @return Currency
     */
    function currency(string $currency): Currency
    {
        return new Currency($currency);
    }
}

if (! function_exists('money')) {
    /**
     * takes a value, parse it and return it as App\Utilities\Money type
     * @param mixed $amount
     * @param string $currency = null
     * @param bool $convert = false
     * @return Money
     */
    function money(mixed $amount, string $currency = null, bool $convert = false): Money {
        if (is_null($currency)) {
            /** @var string $currency */
            $currency = env('DEFAULT_CURRENCY', 'USD');
        }
        return new Money($amount, currency($currency), $convert);
    }
}

if (!function_exists('money_format')) {
    /**
     *
     * @param $amount
     * @param $currency_code
     * @param $lang
     *
     * @return mixed
     */
    function money_format($amount, $currency_code, $lang,$add_currency_symbol = true)
    {
        $currency = SettingCurrency::where('code', $currency_code)->first();

        if (!$amount) {
            $amount = 0;
        }

        if ($add_currency_symbol) {
            if ($currency->symbol_first) {
                $format = $currency->symbol . number_format($amount, $currency->precision, $currency->decimal_mark, $currency->thousands_separator);
            } else {
                $format = number_format($amount, $currency->precision, $currency->decimal_mark, $currency->thousands_separator) . $currency->symbol;
            }
        } else {

            $format = number_format($amount, $currency->precision, $currency->decimal_mark, $currency->thousands_separator);
        }


        return $format;
    }
}

