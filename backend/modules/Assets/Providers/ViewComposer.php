<?php

namespace Modules\Assets\Providers;

use Illuminate\Support\ServiceProvider as Provider;
use Modules\Assets\Http\ViewComposers\AddAssetsTab;
use View;

class ViewComposer extends Provider
{
    /**
     * Register bindings in the container.
     *
     * @return void
     */
    public function boot()
    {
        // Add Assets tab in employee details page
        View::composer(['employees::employees.show'], AddAssetsTab::class);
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
