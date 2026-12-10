<?php

namespace Modules\Expenses\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider;
use Modules\Employees\Events\EmployeeCreated;
use Modules\Employees\Events\EmployeeUpdated;
use Modules\Expenses\Listeners\DocumentItemCloned;
use Modules\Expenses\Listeners\SetApproverForEmployee;

class Event extends EventServiceProvider
{
    protected $listen = [
        'cloner::cloned: App\Models\Document\DocumentItem' => [
            DocumentItemCloned::class,
        ],
        EmployeeCreated::class => [
            SetApproverForEmployee::class,
        ],
        EmployeeUpdated::class => [
            SetApproverForEmployee::class,
        ],
    ];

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
}
