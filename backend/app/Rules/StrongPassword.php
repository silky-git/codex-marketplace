<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class StrongPassword implements Rule
{
    public function passes($attribute, $value)
    {
        // Check if the value is null, and if so, return true
        if ($value === null) {
            return true;
        }
        
        // Password must be a string and at least 8 characters long
        if (!is_string($value) || strlen($value) < 8) {
            return false;
        }

        // Password must contain at least 1 uppercase letter, 1 lowercase letter, 1 special character, and 1 number
        return preg_match('/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/', $value);
    }

    public function message()
    {
        return __('validation.strong_password');
    }
}
