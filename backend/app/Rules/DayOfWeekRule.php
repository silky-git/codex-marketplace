<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use App\Enums\DayOfWeek as DayOfWeekEnum;

class DayOfWeekRule implements Rule
{
    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value)
    {
        try {
            DayOfWeekEnum::from($value);
            return true;
        } catch (\ValueError $e) {
            return false;
        }
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return 'The selected day is invalid.';
    }
}
