<?php

namespace Modules\Salesperson\Providers;

use Illuminate\Support\ServiceProvider;
use View;

class ViewComposer extends ServiceProvider
{
    /**
     * Register bindings in the container.
     *
     * @return void
     */
    public function boot()
    {
        View::composer(['sales.invoices.create', 'sales.invoices.edit'], 'Modules\Salesperson\Http\ViewComposers\Document');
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
