<?php

namespace App\Console\Commands;

use App\Jobs\Common\DeleteCompany as DeleteCompanyJob;
use App\Models\Common\Company;
use App\Traits\Jobs;
use Illuminate\Console\Command;

class DeleteCompany extends Command
{
    use Jobs;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'company:delete {company_ids* : Company IDs (space or comma-separated)} {--current= : Current company id for context}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Delete one or more companies by id.';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $ids = $this->parseCompanyIds();

        if ($ids->isEmpty()) {
            $this->error('No valid company ids provided.');
            return Command::FAILURE;
        }

        $current_company_id = $this->option('current');

        if (!empty($current_company_id)) {
            $current_company = Company::find($current_company_id);

            if (empty($current_company)) {
                $this->error("Current company [{$current_company_id}] not found.");
                return Command::FAILURE;
            }

            $current_company->makeCurrent();
        }

        $deleted = 0;
        $failed = 0;

        foreach ($ids as $id) {
            $company = Company::find($id);

            if (empty($company)) {
                $this->warn("Company [{$id}] not found.");
                $failed++;
                continue;
            }

            try {
                $this->dispatch(new DeleteCompanyJob($company));
                $this->info("Company [{$id}] deleted.");
                $deleted++;
            } catch (\Throwable $e) {
                $this->error("Failed to delete company [{$id}]: {$e->getMessage()}");
                $failed++;
            }
        }

        if ($deleted === 0) {
            return Command::FAILURE;
        }

        return Command::SUCCESS;
    }

    protected function parseCompanyIds()
    {
        $raw = (array) $this->argument('company_ids');

        return collect($raw)
            ->flatMap(function ($value) {
                $value = trim((string) $value);
                if ($value === '') {
                    return [];
                }

                return preg_split('/[\s,]+/', $value, -1, PREG_SPLIT_NO_EMPTY);
            })
            ->map(function ($value) {
                return (int) $value;
            })
            ->filter(function ($value) {
                return $value > 0;
            })
            ->unique()
            ->values();
    }
}
