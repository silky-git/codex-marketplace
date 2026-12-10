@switch($item->status)
    @case(\Modules\Warehouse\Enums\DocumentFulfillmentsStatus::READY_PICKING->value)
        <span class="px-2.5 py-1 text-xs font-medium rounded-xl bg-blue-200">
            {{ trans('warehouse::fulfillments.status.fulfillments.ready_to_pick') }}
        </span>
    @break

    @case(\Modules\Warehouse\Enums\DocumentFulfillmentsStatus::READY_PACKING->value)
        <span class="px-2.5 py-1 text-xs font-medium rounded-xl bg-gray-200">
            {{ trans('warehouse::fulfillments.status.fulfillments.ready_to_pack') }}
        </span>
    @break

    @case(\Modules\Warehouse\Enums\DocumentFulfillmentsStatus::READY_SHIPPING->value)
        <span class="px-2.5 py-1 text-xs font-medium rounded-xl bg-schemeTertiary-purple text-white">
            {{ trans('warehouse::fulfillments.status.fulfillments.ready_to_ship') }}
        </span>
    @break

    @case(\Modules\Warehouse\Enums\DocumentFulfillmentsStatus::PENDING->value)
        <span class="px-2.5 py-1 text-xs font-medium rounded-xl bg-schemeSecondary-yellow text-white">
            {{ trans('warehouse::fulfillments.status.fulfillments.pending') }}
        </span>
    @break

    @case(\Modules\Warehouse\Enums\DocumentFulfillmentsStatus::PICKING->value)
        <span class="px-2.5 py-1 text-xs font-medium rounded-xl bg-schemePrimary-blue text-white">
            {{ trans('warehouse::fulfillments.status.fulfillments.picking') }}
        </span>
    @break

    @case(\Modules\Warehouse\Enums\DocumentFulfillmentsStatus::PACKING->value)
        <span class="px-2.5 py-1 text-xs font-medium rounded-xl bg-sky-300">
            {{ trans('warehouse::fulfillments.status.fulfillments.packing') }}
        </span>
    @break

    @case(\Modules\Warehouse\Enums\DocumentFulfillmentsStatus::SHIPPING->value)
        <span class="px-2.5 py-1 text-xs font-medium rounded-xl bg-lime-300">
            {{ trans('warehouse::fulfillments.status.fulfillments.shipping') }}
        </span>
    @break

    @case(\Modules\Warehouse\Enums\DocumentFulfillmentsStatus::FULFILLED->value)
        <span class="px-2.5 py-1 text-xs font-medium rounded-xl bg-schemePrimary-green text-white">
            {{ trans('warehouse::fulfillments.status.fulfillments.fulfilled') }}
        </span>
    @break

    @case(\Modules\Warehouse\Enums\DocumentFulfillmentsStatus::CANCELED->value)
        <span class="px-2.5 py-1 text-xs font-medium rounded-xl bg-black text-white">
            {{ trans('warehouse::fulfillments.status.fulfillments.canceled') }}
        </span>
    @break

    @default
@endswitch
