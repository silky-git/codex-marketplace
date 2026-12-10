<?php

namespace Modules\Salesperson\Providers;

use App\Models\Document\Document;
use Illuminate\Support\ServiceProvider;

class Observer extends ServiceProvider
{
    /**
     * Register bindings in the container.
     *
     * @return void
     */
    public function boot()
    {
        Document::observe('Modules\Salesperson\Observers\Document');
    }

    /**
     * Register the service provider.
     *
     * @return void
     */
    public function register()
    {
        //
    }
}
