<?php

namespace App\AuditResolvers;

use OwenIt\Auditing\Contracts\Auditable;
use OwenIt\Auditing\Contracts\Resolver;

class CompanyIdResolver implements Resolver
{

    public static function resolve(Auditable $auditable = null)
    {
        // if(method_exists($auditable, 'company')) {
        //     return $auditable->company_id;
        // }

        return company_id() ?? null;
    }
}
