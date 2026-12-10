<?php

namespace Modules\Zatca\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as Provider;

class Event extends Provider
{
    /**
     * Determine if events and listeners should be automatically discovered.
     *
     * @return bool
     */
    public function shouldDiscoverEvents()
    {
        return true;
    }

    /**
     * Get the listener directories that should be used to discover events.
     *
     * @return array
     */
    protected function discoverEventsWithin()
    {
        return [
            __DIR__ . '/../Listeners',
        ];
    }


    /**
     * The event listener mappings for the application.
     *
     * @var array
     */
    protected $listen = [
        "App\\Events\\Document\\DocumentCreated" => [
            'Modules\\Zatca\\Listeners\\ZatcaReport',
        ],
        "App\\Events\\Document\\DocumentUpdated" => [
            'Modules\\Zatca\\Listeners\\ZatcaReport',
        ],
        "App\\Events\\Banking\\TransactionCreated" => [
            'Modules\\Zatca\\Listeners\\ZatcaTransactionListener',
        ],
    ];
}
