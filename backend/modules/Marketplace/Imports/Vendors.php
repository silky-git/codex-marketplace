<?php

namespace Modules\Marketplace\Imports;

use App\Jobs\Common\BulkCreateVendor;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;
use Illuminate\Contracts\Queue\ShouldQueue;
use Maatwebsite\Excel\Concerns\{
    ToCollection,
    WithHeadingRow,
    WithChunkReading
};

class Vendors implements ToCollection, WithHeadingRow, WithChunkReading, ShouldQueue
{
    protected array $existingStoreNames = [];
    protected array $existingEmails = [];

    protected bool $hasAtLeastOneNewStore = false;

    protected array $duplicateStoreNames = [];
    protected array $duplicateEmails = [];
    protected array $duplicateBoth = [];


    public function __construct()
    {
        $this->existingStoreNames = DB::table('settings')
            ->where('key', 'company.name')
            ->pluck('value')
            ->map(fn ($v) => mb_strtolower(trim($v)))
            ->toArray();

        // Existing user emails
        $this->existingEmails = DB::table('users')
            ->pluck('email')
            ->map(fn ($e) => mb_strtolower(trim($e)))
            ->toArray();
    }
    /**
     * Called for each chunk of rows.
     */
    public function collection(Collection $rows)
    {

        $batch = [];

        foreach ($rows as $row) {
            $mapped = $this->mapRow($row);

            $storeName = trim($mapped['store_name'] ?? '');
            $email     = trim($mapped['email'] ?? '');

            $storeNormalized = mb_strtolower($storeName);
            $emailNormalized = mb_strtolower($email);

            $companyExists = in_array($storeNormalized, $this->existingStoreNames, true);
            $emailExists   = in_array($emailNormalized, $this->existingEmails, true);

            // Both exist
            if ($companyExists && $emailExists) {
                $this->duplicateBoth[] = [
                    'store_name' => $storeName,
                    'email'      => $email,
                ];
                continue;
            }

            // Company exists
            if ($companyExists) {
                $this->duplicateStoreNames[] = $storeName;
                continue;
            }

            // Email exists
            if ($emailExists) {
                $this->duplicateEmails[] = $email;
                continue;
            }

            // Valid row
            $this->hasAtLeastOneNewStore = true;
            $batch[] = $mapped;
        }

        //Nothing valid → throw detailed exception
        if (
            !$this->hasAtLeastOneNewStore &&
            (
                !empty($this->duplicateStoreNames) ||
                !empty($this->duplicateEmails) ||
                !empty($this->duplicateBoth)
            )
        ) {
            throw new \RuntimeException(json_encode([
                'type' => 'DUPLICATE_RECORDS',
                'companies' => array_values(array_unique($this->duplicateStoreNames)),
                'emails'    => array_values(array_unique($this->duplicateEmails)),
                'both'      => $this->duplicateBoth,
            ], JSON_UNESCAPED_UNICODE));
        }

        // Dispatch only valid rows
        foreach (array_chunk($batch, 100) as $chunk) {
            BulkCreateVendor::dispatch($chunk);
        }

            
    }

    /**
     * Excel chunk size
     */
    public function chunkSize(): int
    {
        return 500;
    }

    /**
     * Map row to array
     */
    private function mapRow($row): array
    {
        return [
            'cr_number'             => trim($row['cr_number'] ?? ''),
            'cr_expire_date'        => trim($row['cr_expire_date'] ?? ''),
            'store_name'            => trim($row['store_name'] ?? ''),
            'first_name'            => trim($row['first_name'] ?? ''),
            'last_name'             => trim($row['last_name'] ?? ''),
            'username'              => trim($row['username'] ?? ''),
            'email'                 => trim($row['email'] ?? ''),
            'city'                  => trim($row['city'] ?? ''),
            'street'                => trim($row['street'] ?? ''),
            'phone_code'            => $row['phone_code'] ?? '',
            'phone'                 => $row['phone'] ?? '',
            'country'               => $row['country'] ?? '',
            'main_company_category' => $row['main_company_category'] ?? '',
            'company_category'      => $row['company_category'] ?? '',
            'logo'                  => $row['logo'] ?? null,
        ];
    }
}





/*

namespace Modules\Marketplace\Imports;

use App\Abstracts\Import;
use App\Jobs\Common\BulkCreateVendor;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class Vendors extends Import implements ToModel, WithHeadingRow
{
    //Map each row to a model or dispatch a job
    
    public function model(array $row)
    {
        //Normalize and clean row values
        $row = $this->map($row);
        
        //Dispatch job for each row
        BulkCreateVendor::dispatch($row);

        return null; 
    }

    //Normalize Excel row values and fill defaults
   
    public function map($row): array
    {
        return [
            'cr_number'             => trim($row['cr_number'] ?? $row[0] ?? ''),
            'cr_expire_date'        => trim($row['cr_expire_date'] ?? $row[1] ?? ''),
            'store_name'            => trim($row['store_name'] ?? $row[3] ?? ''),
            'first_name'            => trim($row['first_name'] ?? $row[4] ?? ''),
            'last_name'             => trim($row['last_name'] ?? $row[5] ?? ''),
            'username'              => trim($row['username'] ?? $row[6] ?? ''),
            'email'                 => trim($row['email'] ?? $row[7] ?? ''),
            'city'                  => trim($row['city'] ?? $row[8] ?? ''),
            'street'                => trim($row['street'] ?? $row[9] ?? ''),
            'phone_code'            => $row['phone_code'] ?? $row[10] ?? '',
            'phone'                 => $row['phone'] ?? $row[11] ?? '',
            'country'               => $row['country'] ?? $row[12] ?? '',
            'main_company_category' => $row['main_company_category'] ?? $row[13] ?? '',
            'company_category'      => $row['company_category'] ?? $row[14] ?? '',
            'logo'                  => $row['logo'] ?? $row[15] ?? null,
        ];
    }
}
*/