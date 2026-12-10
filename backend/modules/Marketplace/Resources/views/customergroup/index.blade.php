<x-layouts.admin>
    <x-slot name="title">{{ trans_choice('marketplace::general.Customer-group', 2) }}</x-slot>

    <x-slot name="favorite"
        title="{{ trans_choice('marketplace::general.Customer-group', 2) }}"
        icon="person"
        route="marketplace.customer-group.index"
    ></x-slot>

    <x-slot name="buttons">
        <x-customergroup.index.buttons type="customer" />
    </x-slot>

{{--    <x-slot name="moreButtons">--}}
{{--        <x-contacts.index.more-buttons type="customer" />--}}
{{--    </x-slot>--}}

    <x-slot name="content">
        <x-customergroup.index.content type="customer" :contacts="$customers" />
    </x-slot>

    <x-contacts.script type="customer" />
</x-layouts.admin>
