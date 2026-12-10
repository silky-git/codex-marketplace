<?php

namespace App\Console\Commands;

use App\Models\PartnersApiToken;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

class IssueApiToken extends Command
{
    protected $signature = 'tokens:issue {--name=} {--scopes=* : Comma-separated or multiple --scopes options} {--days= : Expiry in days} {--disabled}';

    protected $description = 'Issue a new API bearer token (no login). Prints the plain token once.';

    public function handle(): int
    {
        $name = $this->option('name') ?? 'token';

        $scopes = $this->option('scopes') ?? [];
        if (count($scopes) === 1 && is_string($scopes[0]) && str_contains($scopes[0], ',')) {
            $scopes = array_filter(array_map('trim', explode(',', $scopes[0])));
        }

        if (empty($scopes)) {
            $scopes = ['tenant_signup'];
        }

        $days = $this->option('days');
        $expiresAt = null;
        if (!is_null($days) && $days !== '') {
            $expiresAt = Carbon::now()->addDays((int) $days);
        }

        $enabled = !$this->option('disabled');

        $plain = bin2hex(random_bytes(32));
        $hash = hash('sha256', $plain);

        $token = new PartnersApiToken();
        $token->fill([
            'name' => $name,
            'token_hash' => $hash,
            'token_plain' => $plain,
            'scopes' => $scopes,
            'enabled' => $enabled,
            'expires_at' => $expiresAt,
            'created_by' => auth()->id() ?: null,
        ]);
        $token->save();

        $this->info('API token created successfully. Store this token securely; it will not be shown again.');
        $this->line('Name: ' . $name);
        $this->line('Scopes: ' . implode(',', $scopes));
        if ($expiresAt) {
            $this->line('Expires At: ' . $expiresAt->toDateTimeString());
        }
        $this->newLine();
        $this->line('Plain Token:');
        $this->line($plain);

        return Command::SUCCESS;
    }
}
