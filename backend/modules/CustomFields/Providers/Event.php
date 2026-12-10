<?php

namespace Modules\CustomFields\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class Event extends ServiceProvider
{
    /**
     * The event listener mappings for the module.
     *
     * @var array
     */
    protected $listen = [
        'cloner::cloned: App\Models\Document\Document' => [
            \Modules\CustomFields\Listeners\CloneField::class,
        ],
        'cloner::cloned: App\Models\Document\DocumentItem' => [
            \Modules\CustomFields\Listeners\CloneField::class,
        ],
        'cloner::cloned: App\Models\Common\Company' => [
            \Modules\CustomFields\Listeners\CloneField::class,
        ],
        'cloner::cloned: App\Models\Common\Item' => [
            \Modules\CustomFields\Listeners\CloneField::class,
        ],
        'cloner::cloned: App\Models\Common\Contact' => [
            \Modules\CustomFields\Listeners\CloneField::class,
        ],
        'cloner::cloned: App\Models\Banking\Account' => [
            \Modules\CustomFields\Listeners\CloneField::class,
        ],
        'cloner::cloned: App\Models\Banking\Transfer' => [
            \Modules\CustomFields\Listeners\CloneField::class,
        ],
        'cloner::cloned: App\Models\Banking\Transaction' => [
            \Modules\CustomFields\Listeners\CloneField::class,
        ],
        'eloquent.saved: Modules\Employees\Models\Employee' => [
            \Modules\CustomFields\Listeners\Employees\EmployeeSaved::class,
        ],
        'eloquent.deleted: Modules\Employees\Models\Employee' => [
            \Modules\CustomFields\Listeners\Employees\EmployeeDeleted::class,
        ],
        'eloquent.saved: Modules\Employees\Models\Department' => [
            \Modules\CustomFields\Listeners\Employees\DepartmentSaved::class,
        ],
        'eloquent.deleted: Modules\Employees\Models\Department' => [
            \Modules\CustomFields\Listeners\Employees\DepartmentDeleted::class,
        ],
        'eloquent.saved: Modules\Assets\Models\Asset' => [
            \Modules\CustomFields\Listeners\Assets\AssetSaved::class,
        ],
        'eloquent.deleted: Modules\Assets\Models\Asset' => [
            \Modules\CustomFields\Listeners\Assets\AssetDeleted::class,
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
