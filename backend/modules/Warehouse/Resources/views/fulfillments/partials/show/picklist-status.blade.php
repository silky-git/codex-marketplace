@php
    $badge_details = match ($item->status) {
        \Modules\Warehouse\Enums\FulfillmentItemStatus::UNPICKED->value => [
            'color' => 'bg-gray-400',
            'name' => trans('warehouse::fulfillments.status.fulfillments.un_picked'),
        ],
        \Modules\Warehouse\Enums\FulfillmentItemStatus::PARTIALLY_PICKED->value => [
            'color' => 'bg-gray-600',
            'name' => trans('warehouse::fulfillments.status.fulfillments.partially_picked'),
        ],
        \Modules\Warehouse\Enums\FulfillmentItemStatus::PICKED->value => [
            'color' => 'bg-green-400',
            'name' => trans('warehouse::fulfillments.status.fulfillments.picked'),
        ],
        \Modules\Warehouse\Enums\FulfillmentItemStatus::ISSUE->value => [
            'color' => 'bg-red-300',
            'name' => trans('warehouse::fulfillments.status.fulfillments.issue'),
        ],
        \Modules\Warehouse\Enums\FulfillmentItemStatus::PACKED->value => [
            'color' => 'bg-sky',
            'name' => trans('warehouse::fulfillments.status.fulfillments.packed'),
        ],
        \Modules\Warehouse\Enums\FulfillmentItemStatus::SHIPPED->value => [
            'color' => 'bg-green-600',
            'name' => trans('warehouse::fulfillments.status.fulfillments.shipped'),
        ],
        default => [
            'color' => '',
            'name' => '',
        ],
    };
@endphp

<x-tooltip placement="top" message="{{ $badge_details['name'] }}">
    <div class="flex justify-center">
        <span class="p-1.5 ml-2 rounded-full {{ $badge_details['color'] }}">
        </span>
    </div>
</x-tooltip>
