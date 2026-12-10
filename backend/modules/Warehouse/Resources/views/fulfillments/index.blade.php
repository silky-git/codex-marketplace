<x-layouts.admin>
    <x-slot name="title">{{ trans_choice('warehouse::fulfillments.name', 2) }}</x-slot>

    <x-slot name="favorite" title="{{ trans_choice('warehouse::binLocations.name', 2) }}" icon="layers"
        route="warehouse.bin-locations.index"></x-slot>

    <x-slot name="moreButtons">
        <x-dropdown id="dropdown-more-actions">
            <x-slot name="trigger">
                <span class="material-icons">more_horiz</span>
            </x-slot>

            <x-dropdown.link href="{{ route('warehouse.fulfillment.export') }}">
                {{ trans('general.export') }}
            </x-dropdown.link>
        </x-dropdown>
    </x-slot>

    <x-slot name="content">
        <x-index.container>
            <div class="inline-flex justify-between gap-4 w-full">
                <x-index.search search-string="Modules\Warehouse\Models\DocumentFulfillment"
                    bulk-action="Modules\Warehouse\BulkActions\DocumentFulfillments" />
                @include('warehouse::fulfillments.partials.filter-buttons')
            </div>

            @include('warehouse::fulfillments.partials.home-tabs')

            @include('warehouse::fulfillments.partials.index-table')
            <x-pagination :items="$fulfillments" />
        </x-index.container>
    </x-slot>

    <x-script folder="warehouse" file="fulfillments" />
</x-layouts.admin>
