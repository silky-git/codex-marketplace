<?php

use App\Http\Controllers\Settings\Invoice;
use App\Models\Auth\User;
use App\Traits\Sources;
use App\Utilities\Date;
use App\Traits\DateTime;
use App\Utilities\Money;
use App\Utilities\Widgets;
use Illuminate\Support\Str;
use App\Models\Common\Company;
use App\Models\Kpi\Auth\OperatorCompany;
use App\Models\Module\Module;
use App\Models\Setting\Category;
use App\Utilities\Setting as UtilitiesSetting;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Modules\Inventory\Models\Warehouse;
use Modules\Warehouse\Models\DocumentFulfillment;
use Modules\Zatca\Helpers\InvoiceHelper;
use App\Models\Kpi\MailSetting;

if (!function_exists('user_permissions')) {
    /**
     * Get the authenticated user.
     *
     * @return \App\Models\Auth\User
     */
    function user_permissions()
    {
        $user = user();

        $permissions = $user->roles->first()->permissions();

        return $permissions;
    }
}

if (!function_exists('user')) {
    /**
     * Get the authenticated user.
     *
     * @return \App\Models\Auth\User
     */
    function user()
    {
        return auth()->user();
    }
}
if (!function_exists('admin')) {
    /**
     * Get the authenticated user.
     *
     * @return \App\Models\Auth\User
     */
    function admin()
    {
        return auth()->guard('admin')->user();
    }
}

if (!function_exists('operator')) {
    /**
     * Get the authenticated operator.
     */
    function operator()
    {
        if (auth('api')->check()) {
            return auth('api')->user();
        }

        return auth()->guard('operator')->user();
    }
}

if (!function_exists('user_id')) {
    /**
     * Get id of current user.
     */
    function user_id(): int|null
    {
        return user()?->id;
    }
}

if (!function_exists('company_date_format')) {
    /**
     * Get the date format of company.
     */
    function company_date_format(): string
    {
        $date_time = new class()
        {
            use DateTime;
        };

        return $date_time->getCompanyDateFormat();
    }
}

if (!function_exists('company_date')) {
    /**
     * Format the given date based on company settings.
     */
    function company_date($date): string
    {
        return Date::parse($date)->format(company_date_format());
    }
}

if (!function_exists('show_widget')) {
    /**
     * Show a widget.
     *
     * @return string
     */
    function show_widget()
    {
        $arguments = func_get_args();

        $model = array_shift($arguments);

        return Widgets::show($model, ...$arguments);
    }
}

if (!function_exists('company')) {
    /**
     * Get current/any company model.
     */
    function company(int|null $id = null): Company|null
    {
        $company = null;

        if (is_null($id)) {
            $company = Company::getCurrent();
        }

        if (is_numeric($id)) {
            $company = Company::find($id);
        }

        return $company;
    }
}

if (!function_exists('operator_company')) {
    /**
     * Get current/any operator_company model.
     */
    function operator_company(int|null $id = null): OperatorCompany|null
    {
        $operator_company = null;

        if (is_null($id)) {
            $operator_company = OperatorCompany::getCurrent();
        }

        if (is_numeric($id)) {
            $operator_company = OperatorCompany::find($id);
        }

        return $operator_company;
    }
}

if (!function_exists('company_id')) {
    /**
     * Get id of current company.
     */
    function company_id(): int|null
    {
        return admin() ? admin()->id : (company()?->id);
    }
}

if (!function_exists('operator_company_id')) {
    /**
     * Get id of current company.
     */
    function operator_company_id(): int|null
    {
        return operator() ? operator()->id : (operator_company()?->id);
    }
}

if (!function_exists('operator_id')) {
    /**
     * Get id of current user.
     */
    function operator_id(): int|null
    {
        return operator()?->id;
    }
}

if (!function_exists('should_queue')) {
    /**
     * Check if queue is enabled.
     */
    function should_queue(): bool
    {
        return config('queue.default') != 'sync';
    }
}

if (!function_exists('source_name')) {
    /**
     * Get the current source.
     */
    function source_name(string|null $alias = null): string
    {
        $tmp = new class()
        {
            use Sources;
        };

        return $tmp->getSourceName(null, $alias);
    }
}

if (!function_exists('cache_prefix')) {
    /**
     * Cache system added company_id prefix.
     */
    function cache_prefix(): string
    {
        return company_id() . '_';
    }
}

if (!function_exists('array_values_recursive')) {
    /**
     * Get array values recursively.
     */
    function array_values_recursive(array $array): array
    {
        $flat = [];

        foreach ($array as $value) {
            if (is_array($value)) {
                $flat = array_merge($flat, array_values_recursive($value));
            } else {
                $flat[] = $value;
            }
        }

        return $flat;
    }
}

if (!function_exists('running_in_queue')) {
    /**
     * Detect if application is running in queue.
     */
    function running_in_queue(): bool
    {
        return defined('APP_RUNNING_IN_QUEUE') ?? false;
    }
}

if (!function_exists('simple_icons')) {
    /**
     * Get the simple icon content
     */
    function simple_icons(string $name): string
    {
        $path = base_path('vendor/simple-icons/simple-icons/icons/' . $name . '.svg');

        return file_get_contents($path);
    }
}

if (!function_exists('default_currency')) {
    /**
     * Get the default currency code
     */
    function default_currency(): string
    {
        return setting('default.currency');
    }
}

if (!function_exists('env_is_production')) {
    /**
     * Determine if the application is in the production environment
     */
    function env_is_production(): bool
    {
        return config('app.env') === 'production';
    }
}

if (!function_exists('env_is_development')) {
    /**
     * Determine if the application is in the development environment
     */
    function env_is_development(): bool
    {
        return config('app.env') === 'development';
    }
}

if (!function_exists('env_is_build')) {
    /**
     * Determine if the application is in the build environment
     */
    function env_is_build(): bool
    {
        return config('app.env') === 'build';
    }
}

if (!function_exists('env_is_local')) {
    /**
     * Determine if the application is in the local environment
     */
    function env_is_local(): bool
    {
        return config('app.env') === 'local';
    }
}

if (!function_exists('env_is_testing')) {
    /**
     * Determine if the application is in the testing environment
     */
    function env_is_testing(): bool
    {
        return config('app.env') === 'testing';
    }
}

if (!function_exists('getCategorySettingsRoute')) {
    /**
     * return the current route based on from where the request was made
     */
    function getCategorySettingsRoute()
    {
        if (request()->segment(2) != 'settings') {
            throw new \Exception('Not a categories settings request');
        }

        if ($type = Category::OF_SPECIFIC_TYPE()) {
            return $type . '.categories';
        }
        return 'categories';
    }
}

if (!function_exists('isCategoryOfSpecificType')) {
    function isCategoryOfSpecificType()
    {
        // TODO:need to check
        // if (request()->segment(2) != 'settings') {
        //     throw new \Exception('Not a categories settings request');
        // }
        return Category::OF_SPECIFIC_TYPE();
    }
}

if (!function_exists('numberToGroupedThousands')) {
    /**
     * Format a number with grouped thousands and removes unnecessary
     * @param int|float $number
     */
    function numberToGroupedThousands(int|float $number)
    {
        if ($number == 0) {
            return 0;
        }

        if (is_integer($number)) {
            return number_format($number);
        }

        $whole = floor($number);      // 1
        $fraction = $number - $whole;

        $formatedNumber = number_format($number, 2);

        if ($fraction == 0) {
            return Str::remove('.00', $formatedNumber);
        }

        return $formatedNumber;
    }
}

if (!function_exists('is_module_enabled')) {
    /**
     * Checks if module is enabled
     * @param string $alias module alias
     * @return boolean
     */
    function is_module_enabled(string $alias): bool
    {
        return (Module::where('company_id', company_id())
            ->where('alias', $alias)
            ->where('enabled', true)
            ->exists())
            ? true : false;
    }
}

if (!function_exists('fulfillment_users')) {
    /**
     * Returns user list for fulfillment widget
     * @return Collection
     */
    function fulfillment_users(): Collection
    {
        return company()
            ->users()
            ->enabled()
            ->pluck('name', 'id');
    }
}

if (!function_exists('fulfillment_warehouses')) {
    /**
     * Returns warehouse list for fulfillment widget
     * @return Collection
     */
    function fulfillment_warehouses(): Collection
    {
        return Warehouse::enabled()->pluck('name', 'id');
    }
}

if (!function_exists('sale_order_fulfillment_count')) {
    /**
     * Returns number of fulfillments created from sales order for fulfillment widget
     * @param int $document_id sales document id
     * @return int
     */
    function sale_order_fulfillment_count(int $document_id): int
    {
        return (DocumentFulfillment::where('document_id', $document_id)->exists())
            ? DocumentFulfillment::where('document_id', $document_id)->count()
            : 0;
    }
}

if (!function_exists('sale_order_fulfillment_item')) {
    /**
     * Returns the fulfillment created from sales order for fulfillment widget
     * @param int $document_id sales document id
     * @return \Modules\Warehouse\Models\DocumentFulfillment|null
     */
    function sale_order_fulfillment_item(int $document_id): ?\Modules\Warehouse\Models\DocumentFulfillment
    {
        return DocumentFulfillment::where('document_id', $document_id)->with('warehouse')->first();
    }
}


if (!function_exists('create_joinable_string')) {
    /**
     * Create Joined Strings
     * @param array $string_array Array of strings in joined order
     * @param string $separator Defaults to ', '
     * @return string
     */
    function create_joinable_string(array $string_array, string $separator): string
    {
        $output = '';

        for ($index = 0; $index < count($string_array); $index++) {
            $element = $string_array[$index];
            if (!is_null($element) || !empty($element)) {
                $output .= ($index < count($string_array) - 1) ? $element . $separator : $element;
            }
        }

        return $output;
    }
}

if (!function_exists('isVendor')) {
    /**
     * Get current/any company model.
     */
    function isVendor(): bool
    {
        return company()->isVendor();
    }
}

if (!function_exists('operator_settings')) {
    /**
     * Get / set the specified setting value.
     *
     * If an array is passed as the key, we will assume you want to set an array of values.
     *
     * @param array|string $key
     * @param mixed $default
     *
     * @return mixed
     */
    function operator_settings($key = null, $default = null)
    {
        return new UtilitiesSetting($key, $default);
    }

    if (!function_exists('rsaEncrypt')) {
        /**
         * Encrypt the given value using rsa algorithm
         *
         * @param  string  $value
         * @return mixed
         */
        function rsaEncrypt($value)
        {
            $publicKey = file_get_contents(storage_path(env('PUBLIC_KEY_PATH', 'keys/public-key.pem')));
            if (openssl_public_encrypt($value, $encryptedData, $publicKey, OPENSSL_PKCS1_OAEP_PADDING)) {
                $encryptedDataEncoded = base64_encode($encryptedData);
                return $encryptedDataEncoded;
            } else {
                throw new Exception('RSA encryption failed');
            }
        }
    }

    if (!function_exists('rsaDecrypt')) {
        /**
         * decrypt the given value using rsa algorithm
         *
         * @param  string  $value
         * @return mixed
         */
        function rsaDecrypt($value)
        {
            $encryptedPrivateKey = file_get_contents(storage_path(env('PRIVATE_KEY_PATH', 'keys/private-key.pem')));
            $passphrase = env('PRIVATE_KEY_PASS_PHRASE', '123');
            $privateKey = openssl_pkey_get_private($encryptedPrivateKey, $passphrase);
            $encryptedData = base64_decode($value);
            if (openssl_private_decrypt($encryptedData, $decryptedData, $privateKey, OPENSSL_PKCS1_OAEP_PADDING)) {
                return $decryptedData;
            } else {
                throw new Exception('RSA decryption failed');
            }
        }
    }
}

if (!function_exists('buildWarehousOptions')) {
    function buildWarehousOptions($warehouses, $excludedIds = [], $prefix = ' ')
    {
        $warehouse_options = [];
        foreach ($warehouses as $warehouse) {
            if (!in_array($warehouse->id, $excludedIds)) {
                $warehouse_options[$warehouse->id] = $prefix . $warehouse->name;
            }
            if ($warehouse->sub_warehouses->count()) {
                $warehouse_options = $warehouse_options + buildWarehousOptions($warehouse->sub_warehouses, $excludedIds, $prefix . ' - ');
            }
        }
        return ['' => trans('general.please_select')] + $warehouse_options;
    }
}

if (!function_exists('getUserAllowedWarehouseIds')) {
    /**
     * Get IDs of the allowed warehouses that the user can access.
     */
    function getUserAllowedWarehouseIds($parentIds = []): array
    {
        $allowedIds = [];
        $allowedMainWarehouses = DB::table('user_warehouse')
            ->where('user_id', user_id())
            ->pluck('warehouse_id')
            ->toArray();

        $subWarehouseIds = DB::table('inventory_warehouses')
            ->whereIn('parent_id', $parentIds ?: $allowedMainWarehouses)
            ->pluck('id')
            ->toArray();

        $allowedIds = array_merge($allowedMainWarehouses, $subWarehouseIds);

        if (!empty($subWarehouseIds)) {
            $subSubWarehouseIds = getUserAllowedWarehouseIds($subWarehouseIds);
            $allowedIds = array_merge($allowedIds, $subSubWarehouseIds);
        }

        return array_unique($allowedIds);
    }
}

if (!function_exists('is_json')) {
    /**
     * Check if a string is valid JSON.
     *
     * @param mixed $string
     * @return bool
     */
    function is_json($string)
    {
        json_decode($string);
        return (json_last_error() === JSON_ERROR_NONE);
    }
}

if (!function_exists('updateInvoiceXml')) {
    function updateInvoiceXml(&$invoiceXml, $tag, $value = null)
    {
        if (empty($value)) {
            // Remove the entire line containing the tag
            $invoiceXml = preg_replace('/^\s*' . preg_quote($tag, '/') . '\s*\n?/m', '', $invoiceXml);
        } else {
            // Replace the tag with the actual value
            $invoiceXml = str_replace($tag, $value, $invoiceXml);
        }

        return $invoiceXml;
    }
}

if (!function_exists('signInvoiceWithBash')) {
    /**
     * Signs an XML invoice using a certificate and private key through a bash script.
     *
     * @param string $xml_invoice The XML invoice content.
     * @param string $cert_text The certificate text.
     * @param string $private_key_text The private key text.
     * @return string The output from the bash command or an error message.
     */
    function signInvoiceWithBash($script_path, $xml_invoice, $cert_text, $private_key_text,$previous_hash = "NWZlY2ViNjZmZmM4NmYzOGQ5NTI3ODZjNmQ2OTZjNzljMmRiYzIzOWRkNGU5MWI0NjcyOWQ3M2EyN2ZiNTdlOQ==")
    {
        // Validate inputs
        if (empty($xml_invoice) || empty($cert_text) || empty($private_key_text) || !file_exists($script_path)) {
            return "Error: All inputs must be provided.";
        }

        // Escape the input to prevent shell injection
        $escaped_xml_invoice = escapeshellarg($xml_invoice);
        $escaped_cert_text = escapeshellarg($cert_text);
        $escaped_private_key_text = escapeshellarg($private_key_text);
        $script_path = $script_path;
        $escaped_previous_hash = escapeshellarg($previous_hash);

        // Create a Bash command to execute the script with these inputs
        $bash_command = "bash $script_path $escaped_xml_invoice $escaped_cert_text $escaped_private_key_text $escaped_previous_hash";

        // Execute the Bash command and capture the output
        $output = shell_exec($bash_command);

        // Check if the command executed successfully
        if ($output === null) {
            return "Error: Failed to execute the bash command.";
        }

        return $output;
    }
}

if (!function_exists('convertEcPrivateKeyToBase64')) {
    /**
     * Convert EC private key from PEM string and return clean base64 string (no headers/footers).
     *
     * @param string $pemKey The EC private key in PEM format.
     * @return string|null   The base64-encoded key without header/footer, or null on failure.
     */
    function convertEcPrivateKeyToBase64(string $pemKey): ?string
    {
        // Set content type as plain text
        header('Content-Type: text/plain');

        // Create temp files
        $tempInput = tempnam(sys_get_temp_dir(), 'ec_key_input_');
        $tempOutput = tempnam(sys_get_temp_dir(), 'ec_key_output_');

        // Write PEM content to input file
        file_put_contents($tempInput, $pemKey);

        // Convert using OpenSSL
        $command = "openssl ec -in " . escapeshellarg($tempInput) . " -out " . escapeshellarg($tempOutput);
        exec($command, $output, $returnCode);

        // On success, read and clean output
        if ($returnCode === 0 && file_exists($tempOutput)) {
            $converted = file_get_contents($tempOutput);

            // Remove PEM headers/footers and line breaks
            $cleaned = preg_replace('/-----.*?-----/', '', $converted);
            $cleaned = str_replace(["\r", "\n"], '', $cleaned);

            // Clean up temp files
            unlink($tempInput);
            unlink($tempOutput);

            return $cleaned;
        }

        // Clean up even on failure
        @unlink($tempInput);
        @unlink($tempOutput);

        return null;
    }
}

if (!function_exists('generateEGSSerialNumber')) {

    function generateEGSSerialNumber($manufacturer = "SILKY", $model = "V2")
    {
        $company_id = company_id();

        $randomPart = strtoupper(bin2hex(random_bytes(4)));
        $manufacturer = strtoupper(preg_replace('/\s+/', '', $manufacturer));
        $model = strtoupper(preg_replace('/\s+/', '', $model));
        return "{$manufacturer}|{$model}|{$company_id}|{$randomPart}";
    }
}

if (!function_exists('computePreviousInvoiceHash')) {
    /**
     * Compute the previous invoice hash for the current invoice.
     *
     * @param string $invoice The invoice data containing the previous invoice hash.
     * @return string The Base64 encoded SHA256 hash of the combined data.
     */

    function computePreviousInvoiceHash($invoice)
    {

        if (!empty($invoice)) {

            $invoice = base64_decode($invoice);

            $qrCode  = InvoiceHelper::getQRCodeFromXML($invoice);

            $ubl = InvoiceHelper::getUBLExtensionFromXml($invoice);

            $crypt = "MEQCICmtC5RRUL6T4W8CyS/KvTRJzd2pvSrRksxB/JBmGpq5AiAJmedQkmzdaBlbBWamjueKQfBVEKkLl30JQZukU+IXwA==";

            $prev = "HJzCQtq3MOEmJYLs5S9h7Tzd0WZPrt51B9gK8eJJzUI=";

            $data = $ubl . $prev . $qrCode . $crypt;

            $hash = hash('sha256', $data);



            $file = storage_path('logs/qr.xml');
            file_put_contents($file, $qrCode);

            $file2 = storage_path('logs/qr2.xml');
            file_put_contents($file2, $invoice);

            $file3 = storage_path('logs/qr3.xml');
            file_put_contents($file3, $ubl);

            return base64_encode($hash);


        } else {
            $defaultHash = "NWZlY2ViNjZmZmM4NmYzOGQ5NTI3ODZjNmQ2OTZjNzljMmRiYzIzOWRkNGU5MWI0NjcyOWQ3M2E5N2ZiNTdlOQ==";
            return $defaultHash;
        }
    }

    if (!function_exists('mail_settings')) {
        function mail_settings($key, $default = null)
        {
            $settings = MailSetting::where('mail_mailer', 'smtp')->where('is_active', 1)->first();
            return $settings?->$key ?? $default;
        }
    }
}
