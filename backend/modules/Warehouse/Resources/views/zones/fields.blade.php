<x-form.section>
    <x-slot name="head">
        <x-form.section.head title="{{ trans('general.general') }}" />
    </x-slot>

    <x-slot name="body">
        <x-form.group.select name="warehouse_id" label="{{ trans_choice('warehouse::zones.fields.warehouse_id', 1) }}" :options="$warehouses" :selected="$zone->warehouse_id ?? null" required autocomplete="off" />

        <x-form.group.text name="name" label="{{ trans('warehouse::zones.fields.name') }}"  not-required />

        <x-form.group.text name="code" label="{{ trans('warehouse::zones.fields.code') }}"  required />

        <x-form.group.textarea name="description" label="{{ trans('warehouse::zones.fields.description') }}" not-required/>

    </x-slot>
</x-form.section>

<x-form.section>
    <x-slot name="foot">
        <x-form.buttons cancel-route="warehouse.zones.index" />
    </x-slot>
</x-form.section>
