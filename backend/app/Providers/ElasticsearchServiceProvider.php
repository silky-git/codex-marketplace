<?php

namespace App\Providers;

use Elastic\Elasticsearch\ClientBuilder as ElasticsearchClientBuilder;
use Illuminate\Support\ServiceProvider;

class ElasticsearchServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->singleton('elasticsearch', function ($app) {
            return ElasticsearchClientBuilder::create()
                ->setHosts([$app['config']->get('database.connections.elasticsearch.host')])
                ->build();
        });
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}
