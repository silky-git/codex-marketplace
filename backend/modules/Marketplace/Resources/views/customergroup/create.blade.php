<x-layouts.admin>
    <x-slot name="title">
        {{ trans_choice('marketplace::customer-group.new', 1) }}
    </x-slot>

    <x-slot name="favorite"
        title="    {{ trans_choice('marketplace::customer-group.new', 1) }}"
        icon="person"
        route="marketplace.customer-group.create"
    ></x-slot>
    <x-slot name="content">
        <x-customergroup.form.content type="customer"  hide-logo />
    </x-slot>

</x-layouts.admin>
