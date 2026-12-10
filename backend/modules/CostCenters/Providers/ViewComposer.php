<?php

namespace Modules\CostCenters\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

class ViewComposer extends ServiceProvider
{
    /**
     * boot the service provider.
     *
     * @return void
     */
    public function boot()
    {
        // View::composer(
        //     [
        //         'components.documents.form.content'
        //     ],
        //     'Modules\CostCenters\Http\ViewComposer\Document'
        // );

        // View::composer(
        //     [
        //         'banking.transactions.create',
        //         'banking.transactions.edit',
        //     ],
        //     'Modules\CostCenters\Http\ViewComposer\Transaction'
        // );
    }

    /**
     * Get the services provided by the provider.
     *
     * @return array
     */
    public function provides()
    {
        return [];
    }
}
