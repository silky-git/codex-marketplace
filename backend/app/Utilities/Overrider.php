<?php

namespace App\Utilities;

use Akaunting\Money\Money;
use Illuminate\Support\Str;
use App\Models\Setting\Currency;

class Overrider
{
    public static $company_id;

    public static function load($type)
    {
        // Overrides apply per company
        $company_id = company_id();
        if (empty($company_id)) {
            return;
        }

        static::$company_id = $company_id;

        $method = 'load' . ucfirst($type);

        static::$method();
    }

    protected static function loadSettings()
    {
        // Timezone
        $timezone = setting('localisation.timezone');

        if (empty($timezone)) {
            $timezone = config('setting.fallback.localisation.timezone');
        }

        config(['app.timezone' => $timezone]);
        date_default_timezone_set(config('app.timezone'));

        // Email
        $email_protocol = env('MAIL_DRIVER', setting('email.protocol', 'mail'));
        config(['mail.default' => $email_protocol]);
        config(['mail.from.name' => setting('company.name')]);
        config(['mail.from.address' => setting('company.email')]);


        if ($email_protocol == 'sendmail') {
            config(['mail.mailers.sendmail.path' => setting('email.sendmail_path')]);
        } elseif ($email_protocol == 'smtp') {
            config(['mail.mailers.smtp.host' => mail_settings('mail_host', env('MAIL_HOST'))]);
            config(['mail.mailers.smtp.port' => mail_settings('mail_port', env('MAIL_PORT'))]);
            config(['mail.mailers.smtp.username' => mail_settings('mail_username', env('MAIL_USERNAME'))]);
            config(['mail.mailers.smtp.password' => mail_settings('mail_password', env('MAIL_PASSWORD'))]);
            config(['mail.mailers.smtp.encryption' => mail_settings('mail_encryption', env('MAIL_ENCRYPTION'))]);

            config(['mail.from.address' => mail_settings('mail_from_address', env('MAIL_FROM_ADDRESS'))]);
            config(['mail.from.name' => mail_settings('mail_from_name', env('MAIL_FROM_NAME'))]);

            if (Str::contains(config('mail.mailers.smtp.username'), 'silkysys.com')) {
                config(['mail.from.address' => mail_settings('mail_from_address', env('MAIL_FROM_ADDRESS'))]);
            }
        }

        // Locale
        if (! session('locale')) {
            $locale = user()->locale ?? setting('default.locale');

            app()->setLocale($locale);
        }

        // Set locale for Money package
        Money::setLocale(app()->getLocale());

        // Set app url dynamically if empty
        if (! config('app.url')) {
            config(['app.url' => url('/')]);
        }
    }

    protected static function loadCurrencies()
    {
        $currencies = Currency::all();

        foreach ($currencies as $currency) {
            config(['money.' . $currency->code . '.name' => $currency->name]);
            config(['money.' . $currency->code . '.rate' => $currency->rate]);
            config(['money.' . $currency->code . '.precision' => $currency->precision]);
            config(['money.' . $currency->code . '.symbol' => $currency->symbol]);
            config(['money.' . $currency->code . '.symbol_first' => $currency->symbol_first]);
            config(['money.' . $currency->code . '.decimal_mark' => $currency->decimal_mark]);
            config(['money.' . $currency->code . '.thousands_separator' => $currency->thousands_separator]);
        }

        // Set currencies with new settings
        \Akaunting\Money\Currency::setCurrencies(config('money'));
    }
}
