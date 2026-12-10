<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use League\OAuth2\Client\Grant\RefreshToken;
use Modules\Salla\Models\SallaAccounting;
use Salla\OAuth2\Client\Provider\Salla;

class SallaRefreshToken extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'salla:refresh-token';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'refresh auth token with salla';

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $sallaAccounting = SallaAccounting::where('expire_date_token', Carbon::now()->format('Y-m-d'))->get();

        $sallaClientId = config('salla.client_id');
        $sallaClientSecretKey = config('salla.client_secret');

        foreach($sallaAccounting as $item){
            $provider = new Salla([
                'clientId' => $sallaClientId,
                'clientSecret' => $sallaClientSecretKey,
            ]);

            $refreshToken = $item->refresh_token;

            $token = $provider->getAccessToken('refresh_token', ['refresh_token' => $refreshToken]);

            $item->update([
                'access_token' => $token->getToken(),
                'expire_date_token' => date("Y-m-d", $token->getExpires()),
                'refresh_token' =>  $token->getRefreshToken(),
            ]);
        }
    }
}
