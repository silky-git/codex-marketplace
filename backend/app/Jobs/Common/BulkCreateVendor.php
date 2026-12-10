<?php

namespace App\Jobs\Common;

use App\Jobs\Auth\NewUser;
use App\Models\Common\Company;
use App\Jobs\Common\InstallVendorModules;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class BulkCreateVendor implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected array $rows;
    protected $operators;
    protected static array $importedStoreNames = []; // track names in current import
    protected static array $existingStoreNames = []; // preload existing store names

    protected static array $importedEmails = [];   // track emails in current import
    protected static array $existingEmails = [];   // preload existing emails


    public function __construct(array $rows)
    {
        $this->rows = $rows;

        // Load operators ONCE
        $this->operators = DB::table('operator_users')
            ->where('enabled', 1)
            ->get();
        
        // Preload existing store names for validation
        self::$existingStoreNames = DB::table('settings')
            ->where('key', 'company.name')
            ->pluck('value')
            ->map(fn($v) => mb_strtolower(trim($v)))
            ->toArray();

        // Preload existing emails
        self::$existingEmails = DB::table('users')
            ->pluck('email')
            ->map(fn ($e) => mb_strtolower(trim($e)))
            ->toArray();
    }

    public function handle()
    {
        set_time_limit(0);

        foreach ($this->rows as $row) {
            $this->processRow($row);
        }

        // Clear settings cache ONCE
        setting()->forgetAll();
    }

    private function processRow(array $row)
    {
        logger()->info('BulkCreateVendor job started for row', ['row' => $row]);

        $phoneNumber = (!empty($row['phone_code']) && !empty($row['phone']))
            ? $row['phone_code'] . $row['phone']
            : null;

        $crExpireDate = $this->normalizeExcelDate($row['cr_expire_date'] ?? null);

        Log::info('Starting vendor creation', [
            'cr_number' => $row['cr_number'] ?? 'N/A',
            'phone' => $phoneNumber,
            'cr_expire_date' => $crExpireDate
        ]);

        // Step 1: Validate row

        $storeName = $row['store_name'] ?? null;
        $email = $row['email'] ?? null;

        $validator = Validator::make([
            'cr_number' => $row['cr_number'] ?? null,
            'cr_expire_date' => $crExpireDate,
            'store_name' => $row['store_name'] ?? null,
            'username' => $row['username'] ?? null,
            'email' => $row['email'] ?? null,
        ], [
            'cr_number' => 'required|string',
            'cr_expire_date' => 'required|date_format:Y-m-d',
            'store_name' => 'required|string',
            'username' => 'required|string',
            'email' => 'required|email',
        ]);

        $validStoreName = $this->validateStoreName($storeName);
        $validEmail = $this->validateEmail($email);

        if ($validator->fails() || !$validStoreName || !$validEmail) {
            $errors = $validator->errors()->all();
            if (!$validStoreName) {
                $errors[] = 'store_name already exists in system';
            }
            if (!$validEmail) {
                $errors[] = 'email already exists in system';
            }
            Log::warning('Vendor validation failed', [
                'row' => $row,
                'errors' => $errors,
            ]);

            return; // Skip this row
        }
        Log::info('Validation passed, proceeding with creation');

        try {
            // Step 2: Create company
            Log::info('Step 2: Creating company');
            $company = $this->createCompany($row);

            Log::info('Company created successfully', ['company_id' => $company->id]);

            // Step 3: Save vendor settings
            Log::info('Step 3: Saving vendor settings');
            $this->saveVendorSettings($row, $company, $crExpireDate, $phoneNumber);
            Log::info('Vendor settings saved successfully');

            // Step 4: Assign operators
            Log::info('Step 4: Assigning operators');
            $this->assignOperators($company);
            Log::info('Operators assigned successfully');

            // Step 5: Ensure role exists
            Log::info('Step 5: Checking/creating role');
            $role = $this->ensureRole($company);
            Log::info('Role ready', ['role_id' => $role->id]);

            // Step 6: Create user
            Log::info('Step 6: Creating user');
            $fullName = trim(($row['first_name'] ?? '') . ' ' . ($row['last_name'] ?? ''));
            dispatch_sync(new NewUser([
                'name' => $fullName,
                'username' => $row['username'] ?? null,
                'email' => $row['email'] ?? null,
                'password' => 'Indeal@12345',
                'locale' => 'en-GB',
                'phone' => $phoneNumber,
                'companies' => [$company->id],
                'roles' => [$role->id],
                'enabled' => 1,
            ]));
            Log::info('User creation dispatched');

            // Step 7: Install modules asynchronously
            Log::info('Step 7: Installing modules asynchronously');
            dispatch(new InstallVendorModules($company->id))->onQueue('low');
            Log::info('Module installation dispatched');

            Log::info("Vendor creation process completed: Company ID {$company->id}");

        } catch (\Exception $e) {
            Log::error('Failed to create vendor', [
                'row' => $row,
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }
    }

    private function createCompany(array $row): Company
    {
        try {
            /*
            $company = dispatch_sync(new CreateCompany([
                'enabled'      => 0,
                'type'         => 'vendor',
                'created_from' => 'api',
                'logo'         => $row['logo'] ?? null,
                'created_at'   => now(),
            ])); */
            
            $company = Company::create([
                'enabled' => 1,
                'is_approved' => 1,
                'type' => 'vendor',
                'created_from' => 'api',
                'created_at' => now(),
            ]);
            return $company;
        } catch (\Exception $e) {
            Log::error('CreateCompany failed', ['error' => $e->getMessage()]);
            throw $e;
        }
    }

    private function saveVendorSettings(array $row, Company $company, $crExpireDate, $phoneNumber)
    {
        try {
            company($company->id); // Boot tenant

            setting()->setExtraColumns(['company_id' => $company->id]);
            setting()->set([
                'company.name' => $row['store_name'] ?? null,
                'company.logo' => $row['logo'] ?? null,
                'vendor.cr_number' => $row['cr_number'] ?? null,
                'vendor.cr_expire_date' => $crExpireDate,
                'vendor.vat_number' => $row['vat_number'] ?? 'N/A',
                'vendor.mobile' => $phoneNumber,
                'vendor.city' => $row['city'] ?? null,
                'vendor.street' => $row['street'] ?? null,
                'vendor.country' => $row['country'] ?? null,
                'vendor.main_company_category' => $row['main_company_category'] ?? null,
                'vendor.company_category' => $row['company_category'] ?? null,
            ]);
            setting()->save();

        } catch (\Exception $e) {
            Log::error('Failed to save vendor settings', [
                'company_id' => $company->id,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }
    /*
    private function assignOperators(Company $company)
    {
        try {
            $operators = DB::table('operator_users')->where('enabled', 1)->get();

            if ($operators->isEmpty()) {
                Log::warning('No enabled operators found');
                return;
            }

            $operatorRows = $operators->map(fn($u) => [
                'operator_id' => $u->id,
                'company_id' => $company->id,
            ])->toArray();

            DB::table('operator_companies')->upsert(
                $operatorRows,
                ['operator_id', 'company_id']
            );
        } catch (\Exception $e) {
            Log::error('Failed to assign operators', ['error' => $e->getMessage()]);
            throw $e;
        }
    }*/
    
    private function assignOperators(Company $company)
    {
        if ($this->operators->isEmpty()) {
            Log::warning('No enabled operators found');
            return;
        }

        $rows = $this->operators->map(fn($u) => [
            'operator_id' => $u->id,
            'company_id'  => $company->id,
        ])->toArray();

        DB::table('operator_companies')->upsert(
            $rows,
            ['operator_id', 'company_id']
        );
    }


    private function ensureRole(Company $company)
    {
        try {
            $role = $company->roles()->first();
            if (!$role) {
                Log::warning('Company has no roles, creating default role', ['company_id' => $company->id]);
                $role = $company->roles()->create([
                    'name' => ['en-GB' => 'Vendor'],
                    'display_name' => 'Vendor',
                ]);
            }
            return $role;
        } catch (\Exception $e) {
            Log::error('Failed to ensure role', ['error' => $e->getMessage()]);
            throw $e;
        }
    }

    private function normalizeExcelDate($value): ?string
    {
        if (empty($value)) {
            Log::warning('Empty CR expire date provided');
            return null;
        }

        try {
            if (is_numeric($value)) {
                $date = Carbon::instance(\PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($value))
                    ->format('Y-m-d');
                Log::info('Normalized numeric date', ['input' => $value, 'output' => $date]);
                return $date;
            }

            $date = Carbon::parse($value)->format('Y-m-d');
            Log::info('Parsed string date', ['input' => $value, 'output' => $date]);
            return $date;

        } catch (\Exception $e) {
            Log::error('Failed to normalize date', ['value' => $value, 'error' => $e->getMessage()]);
            return null;
        }
    }

    public function failed(\Throwable $exception)
    {
        Log::error('BulkCreateVendor job failed permanently', [
            'rows' => $this->rows,
            'exception' => $exception->getMessage(),
            'trace' => $exception->getTraceAsString()
        ]);
    }


    private function validateStoreName(?string $storeName): bool
    {
        if (!$storeName) {
            return false;
        }

        $normalized = mb_strtolower(trim($storeName));

        // Check if already imported in this batch
        if (in_array($normalized, self::$importedStoreNames, true)) {
            return false;
        }

        // Check if exists in DB
        if (in_array($normalized, self::$existingStoreNames, true)) {
            return false;
        }

        // Add to memory
        self::$importedStoreNames[] = $normalized;

        return true;
    }


    private function validateEmail(?string $email): bool
    {
        if (!$email) {
            return false;
        }

        $normalized = mb_strtolower(trim($email));

        // Check duplicate in same import
        if (in_array($normalized, self::$importedEmails, true)) {
            return false;
        }

        // Check existing users table
        if (in_array($normalized, self::$existingEmails, true)) {
            return false;
        }

        // Mark as used in this batch
        self::$importedEmails[] = $normalized;

        return true;
    }






}














/*
namespace App\Jobs\Common;

use App\Jobs\Auth\NewUser;
use App\Jobs\Common\CreateCompany;
use App\Models\Common\Company;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class BulkCreateVendor implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected array $row;

    public function __construct(array $row)
    {
        $this->row = $row;
    }

    public function handle()
    {
        set_time_limit(0);

        $row = $this->row;
        $phoneNumber = (!empty($row['phone_code']) && !empty($row['phone'])) ? $row['phone_code'] . $row['phone'] : null;
        $crExpireDate = $this->normalizeExcelDate($row['cr_expire_date'] ?? null);

        Log::info('Starting vendor creation', [
            'cr_number' => $row['cr_number'] ?? 'N/A',
            'phone' => $phoneNumber,
            'cr_expire_date' => $crExpireDate
        ]);

        // Step 1: Validate row
        $validator = Validator::make([
            'cr_number' => $row['cr_number'] ?? null,
            'cr_expire_date' => $crExpireDate,
            'store_name' => $row['store_name'] ?? null,
            'username' => $row['username'] ?? null,
            'email' => $row['email'] ?? null,
        ], [
            'cr_number' => 'required|string',
            'cr_expire_date' => 'required|date_format:Y-m-d',
            'store_name' => 'required|string',
            'username' => 'required|string',
            'email' => 'required|email',
        ]);

        if ($validator->fails()) {
            Log::warning('Vendor validation failed', [
                'row' => $row,
                'errors' => $validator->errors()->all(),
            ]);
            return;
        }

        Log::info('Validation passed, proceeding with creation');

        try {
            // REMOVED DB::transaction - this can cause timeouts
            // Instead, we'll handle rollback manually if needed
            
            Log::info('Step 1: Creating company');
            
            // Step 2: Create company
            $company = $this->createCompany($row);
            
            if (!$company || !$company->id) {
                throw new \Exception('Company creation failed or returned null');
            }

            Log::info('Company created successfully', ['company_id' => $company->id]);

            // Step 3: Save vendor settings
            Log::info('Step 2: Saving vendor settings');
            $this->saveVendorSettings($row, $company, $crExpireDate, $phoneNumber);
            Log::info('Vendor settings saved');

            // Step 4: Assign operators
            Log::info('Step 3: Assigning operators');
            $this->assignOperators($company);
            Log::info('Operators assigned');

            // Step 5: Ensure role exists
            Log::info('Step 4: Checking/creating role');
            $role = $this->ensureRole($company);
            Log::info('Role ready', ['role_id' => $role->id]);

            // Step 6: Create user
            Log::info('Step 5: Creating user');
            $this->createUser($row, $phoneNumber, $company, $role);
            Log::info('User created successfully');
            
            Log::info('Step 6: Installing modules');
            $this->installModules($company);
            Log::info('Modules installed');

            Log::info("Vendor created successfully: Company ID {$company->id}");

        } catch (\Exception $e) {
            Log::error('Failed to create vendor', [
                'row' => $row,
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            // Re-throw to mark job as failed
            throw $e;
        }
    }   */

   // private function createCompany(array $row)
  //  {
  //      try {
            // Use dispatch_sync() helper function
            /*
            $company = dispatch_sync(new CreateCompany([
                'enabled'      => 0,
                'type'         => 'vendor',
                'created_from' => 'api',
                'logo'         => $row['logo'] ?? null,
                'created_at'   => now(),
            ]));*/
/*
            $company = Company::create([
                'enabled'      => 0,
                'type'         => 'vendor',
                'created_from' => 'api',
                //'logo'         => $row['logo'] ?? null,
                'created_at'   => now(),
            ]);

            return $company;
        } catch (\Exception $e) {
            Log::error('CreateCompany job failed', ['error' => $e->getMessage()]);
            throw $e;
        }
    }   */
   /*
    private function saveVendorSettings(array $row, Company $company, $crExpireDate, $phoneNumber)
    {
        try {
            // Boot tenant
            company($company->id);

            // VERY IMPORTANT: bind company_id for settings
            setting()->setExtraColumns([
                'company_id' => $company->id,
            ]);

            //Set values
            setting()->set([
                'company.name' => $row['store_name'] ?? null,
                'company.logo' => $row['logo'] ?? null,
                'vendor.cr_number' => $row['cr_number'] ?? null,
                'vendor.cr_expire_date' => $crExpireDate,
                'vendor.vat_number' => $row['vat_number'] ?? 'N/A',
                'vendor.mobile' => $phoneNumber,
                'vendor.city' => $row['city'] ?? null,
                'vendor.street' => $row['street'] ?? null,
                'vendor.country' => $row['country'] ?? null,
                'vendor.main_company_category' => $row['main_company_category'] ?? null,
                'vendor.company_category' => $row['company_category'] ?? null,
            ]);

            // Persist
            setting()->save();

            // Clear cache
            setting()->forgetAll();

            Log::info('Vendor settings saved successfully', [
                'company_id' => $company->id
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to save vendor settings', [
                'company_id' => $company->id,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }



    private function assignOperators($company)
    {
        try {
            $operators = DB::table('operator_users')->where('enabled', 1)->get();
            
            if ($operators->isEmpty()) {
                Log::warning('No enabled operators found');
                return;
            }

            $operatorRows = $operators->map(fn($u) => [
                'operator_id' => $u->id,
                'company_id'  => $company->id,
            ])->toArray();

            DB::table('operator_companies')->upsert(
                $operatorRows,
                ['operator_id', 'company_id']
            );
        } catch (\Exception $e) {
            Log::error('Failed to assign operators', ['error' => $e->getMessage()]);
            throw $e;
        }
    }

    private function ensureRole($company)
    {
        try {
            $role = $company->roles()->first();
            
            if (!$role) {
                Log::warning('Company has no roles, creating default role', ['company_id' => $company->id]);
                $role = $company->roles()->create([
                    'name' => ['en-GB' => 'Vendor'],  // Translatable JSON format
                    'display_name' => 'Vendor',  // Regular string
                ]);
            }

            return $role;
        } catch (\Exception $e) {
            Log::error('Failed to ensure role', ['error' => $e->getMessage()]);
            throw $e;
        }
    }

    private function createUser(array $row, $phoneNumber, $company, $role)
    {
        try {
            $fullName = trim(($row['first_name'] ?? '') . ' ' . ($row['last_name'] ?? ''));
            
            // Use dispatch_sync() helper function (cleaner syntax)
            dispatch_sync(new NewUser([
                'name' => $fullName,
                'username' => $row['username'] ?? null,
                'email' => $row['email'] ?? null,
                'password' => 'Indeal@12345',
                'locale' => 'en-GB',
                'phone' => $phoneNumber,
                'companies' => [$company->id],
                'roles' => [$role->id],
                'enabled' => '1',
            ]));
        } catch (\Exception $e) {
            Log::error('Failed to create user', ['error' => $e->getMessage()]);
            throw $e;
        }
    }

    private function normalizeExcelDate($value): ?string
    {
        if (empty($value)) {
            Log::warning('Empty CR expire date provided');
            return null;
        }

        try {
            if (is_numeric($value)) {
                $date = Carbon::instance(\PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($value))
                    ->format('Y-m-d');
                Log::info('Normalized numeric date', ['input' => $value, 'output' => $date]);
                return $date;
            }

            $date = Carbon::parse($value)->format('Y-m-d');
            Log::info('Parsed string date', ['input' => $value, 'output' => $date]);
            return $date;
        } catch (\Exception $e) {
            Log::error('Failed to normalize date', ['value' => $value, 'error' => $e->getMessage()]);
            return null;
        }
    }

    //Handle a job failure.
    public function failed(\Throwable $exception)
    {
        Log::error('BulkCreateVendor job failed permanently', [
            'row' => $this->row,
            'exception' => $exception->getMessage(),
            'trace' => $exception->getTraceAsString()
        ]);
    }


    private function installModules(Company $company): void
    {
        Log::info('Installing modules', ['company_id' => $company->id]);

        $modules = [
            'estimates',
            'inventory',
            'marketplace',
            'offline-payments',
            'pay-tabs',
            'paypal-standard',
            'sales-purchase-orders',
            'warehouse',
        ];

        foreach ($modules as $module) {
            $company->installModule($module);
        }

        Log::info('Modules installed', ['company_id' => $company->id]);
    }



}   */
