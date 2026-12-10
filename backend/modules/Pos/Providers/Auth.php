<?php

namespace Modules\Pos\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Pos\Models\CashRegister;
use Modules\Pos\Policies\CashRegisterPolicy;

class Auth extends ServiceProvider
{
    protected $policies = [
        CashRegister::class => CashRegisterPolicy::class,
    ];

}
