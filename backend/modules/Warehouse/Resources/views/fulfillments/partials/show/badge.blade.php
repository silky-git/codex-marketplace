@switch($fulfillment->status)
    @case(\Modules\Warehouse\Enums\DocumentFulfillmentsStatus::PENDING->value)
        <span class="bg-blue-100 text-white text-sm font-medium mr-2 px-2.5 py-0.5 rounded capitalize">
            {{ trans('warehouse::fulfillments.status.fulfillments.pending') }}
        </span>
    @break

    @case(\Modules\Warehouse\Enums\DocumentFulfillmentsStatus::READY_PICKING->value)
        <span class="bg-violet-300 text-white text-sm font-medium mr-2 px-2.5 py-0.5 rounded capitalize">
            {{ trans('warehouse::fulfillments.status.fulfillments.ready_to_pick') }}
        </span>
    @break

    @case(\Modules\Warehouse\Enums\DocumentFulfillmentsStatus::PICKING->value)
        <span class="bg-violet-500 text-white text-sm font-medium mr-2 px-2.5 py-0.5 rounded capitalize">
            {{ trans('warehouse::fulfillments.status.fulfillments.picking') }}
        </span>
    @break

    @case(\Modules\Warehouse\Enums\DocumentFulfillmentsStatus::READY_PACKING->value)
        <span class="bg-orange-300 text-white text-sm font-medium mr-2 px-2.5 py-0.5 rounded capitalize">
            {{ trans('warehouse::fulfillments.status.fulfillments.ready_to_pack') }}
        </span>
    @break

    @case(\Modules\Warehouse\Enums\DocumentFulfillmentsStatus::PACKING->value)
        <span class="bg-orange-500 text-white text-sm font-medium mr-2 px-2.5 py-0.5 rounded capitalize">
            {{ trans('warehouse::fulfillments.status.fulfillments.packing') }}
        </span>
    @break

    @case(\Modules\Warehouse\Enums\DocumentFulfillmentsStatus::READY_SHIPPING->value)
        <span class="bg-blue-500 text-white text-sm font-medium mr-2 px-2.5 py-0.5 rounded capitalize">
            {{ trans('warehouse::fulfillments.status.fulfillments.ready_to_ship') }}
        </span>
    @break

    @case(\Modules\Warehouse\Enums\DocumentFulfillmentsStatus::SHIPPING->value)
        <span class="bg-green-400 text-white text-sm font-medium mr-2 px-2.5 py-0.5 rounded capitalize">
            {{ trans('warehouse::fulfillments.status.fulfillments.shipping') }}
        </span>
    @break

    @case(\Modules\Warehouse\Enums\DocumentFulfillmentsStatus::FULFILLED->value)
        <span class="bg-green-500 text-white text-sm font-medium mr-2 px-2.5 py-0.5 rounded capitalize">
            {{ trans('warehouse::fulfillments.status.fulfillments.fulfilled') }}
        </span>
    @break

    @case(\Modules\Warehouse\Enums\DocumentFulfillmentsStatus::CANCELED->value)
        <span class="bg-red-500 text-white text-sm font-medium mr-2 px-2.5 py-0.5 rounded capitalize">
            {{ trans('warehouse::fulfillments.status.fulfillments.canceled') }}
        </span>
    @break

    @default
@endswitch
