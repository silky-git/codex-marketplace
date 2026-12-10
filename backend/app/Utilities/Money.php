<?php

namespace App\Utilities;

use Akaunting\Money\Money as MoneyMoney;

/**
 * Overrides the Akaunting/Money class Use numberToGroupedThousands instead of number_format
 */
class Money extends MoneyMoney
{
    public function format(): string
    {
        $negative = $this->isNegative();
        $value = $this->getValue();
        $amount = $negative ? -$value : $value;
        $thousands = $this->currency->getThousandsSeparator();
        $decimals = $this->currency->getDecimalMark();
        $prefix = $this->currency->getPrefix();
        $suffix = $this->currency->getSuffix();
        $value = numberToGroupedThousands($amount);

        return ($negative ? '-' : '') . $prefix . $value . $suffix;
    }

    public function formatSimple(): string
    {
        return numberToGroupedThousands( $this->getValue() );
    }

    public function formatWithoutZeroes(): string
    {
        if ($this->getValue() !== round($this->getValue())) {
            return $this->format();
        }

        $negative = $this->isNegative();
        $value = $this->getValue();
        $amount = $negative ? -$value : $value;
        $thousands = $this->currency->getThousandsSeparator();
        $decimals = $this->currency->getDecimalMark();
        $prefix = $this->currency->getPrefix();
        $suffix = $this->currency->getSuffix();
        $value = numberToGroupedThousands($amount);

        return ($negative ? '-' : '') . $prefix . $value . $suffix;
    }
}
