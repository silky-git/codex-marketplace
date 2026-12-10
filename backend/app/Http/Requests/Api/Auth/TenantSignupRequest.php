<?php

namespace App\Http\Requests\Api\Auth;

use App\Rules\StrongPassword;
use App\Abstracts\Http\FormRequest as BaseFormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Contracts\Validation\Validator;

class TenantSignupRequest extends BaseFormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        // Callback to check existing company legal name in settings
        $uniqueCompanyName = function ($attribute, $value, $fail) {
            $exists = DB::table('settings')
                ->where('key', 'company.name')
                ->where('value', $value)
                ->exists();

            if ($exists) {
                $fail("The {$attribute} has already been taken.");
            }
        };

        $uniqueLegalName = function ($attribute, $value, $fail) {
            $exists = DB::table('settings')
                ->where('key', 'company.legal_name')
                ->where('value', $value)
                ->exists();

            if ($exists) {
                $fail("The {$attribute} has already been taken.");
            }
        };

        return [
            'store_name'            => ['required', $uniqueCompanyName],
            'legal_name'            => ['required', $uniqueLegalName],
            'cr_number'             => 'required|string|digits:10',
            'cr_expire_date'        => 'required|date',
            'vat_number'            => 'nullable|digits:15|regex:/^3[0-9]{13}3$/',
            "main_company_category"         => ["required"],

            "company_category"          => ["required", "string"],

            'first_name'            => 'required|string',
            'last_name'             => 'required|string',
            'username'              => [
                'required',
                'string',
                'unique:users,username',
                'regex:/^[a-zA-Z0-9]+$/',
                'min:6',
                'max:28',
            ],
            'phone'                 => 'required|min:9|max:9',
            'phone_code'            => 'required|string',
            'email'                 => 'required|email|unique:users,email',
            'password'              => ['required', new StrongPassword],
            'password_confirmation' => 'required|min:6|same:password',

            "country"               => "required|string",
            "city"                  => "required|string",
            "address"               => "nullable|string",

            'currency'              => 'nullable|string',
            'locale'                => 'nullable|string',
            "partner_group"        => "nullable|string",
            "partner_user_id"      => "nullable|string",
            "created_from"         => "nullable|string",
            'transaction_ref'      => "nullable|string",
            'onboarding_order_id' => 'nullable',
        ];
    }

    public function messages()
    {
        return [
            'username.regex'    => 'The username may only contain letters and numbers.',
            'vat_number.digits' => 'The VAT number must be exactly 15 digits.',
            'vat_number.regex'  => 'The VAT number format is invalid. It should start with 3, followed by 13 digits, and end with 3.',
            'cr_number.digits'  => 'The CR number must be exactly 10 digits.'
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            response()->json([
                'status'  => false,
                'message' => "Validation errors occurred.",
                'data'    => $this->except(["company_id"]),
                'errors'  => $validator->errors(),
            ], 422)
        );
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'locale'   => $this->input('locale', 'en-GB'), // default locale
            'currency' => $this->input('currency', 'SAR'), // default currency
            'currency_code' => $this->input('currency', 'SAR'), // default currency
        ]);
    }
}
