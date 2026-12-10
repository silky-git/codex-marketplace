<x-layouts.admin>
    <x-slot name="title">{{ trans('general.title.edit', ['type' => trans_choice('inventory::general.warehouses', 1)]) }}</x-slot>

    <x-slot name="content">
        <x-form.container>
            <x-form id="warehouse" method="PATCH" :route="['inventory.warehouses.update', $warehouse->id]" :model="$warehouse">
                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head title="{{ trans('general.general') }}" />
                    </x-slot>

                    <x-slot name="body">
                        <x-form.group.lang-text name="name" label="{{ trans('general.name') }}" :value="$warehouse->getTranslations('name')" />

                    <x-form.group.select
                            name="parent_id" :options="buildWarehousOptions($warehouses,[$warehouse->id])"
                            sort-options="false"
                            not-required
                            label="{{ trans('general.parent') . ' ' . trans_choice('general.Inventory Warehouses', 1) }}" />


                        <x-form.group.text name="email" label="{{ trans('general.email') }}" required />

                        <x-form.group.text name="phone" label="{{ trans('general.phone') }}" required />

                        <x-form.group.textarea name="address" v-model="form.address" label="{{ trans('general.address') }}" required />

                        <x-form.group.text name="city" label="{{ trans_choice('general.cities', 1) }}" required />

                        <x-form.group.text name="zip_code" label="{{ trans('general.zip_code') }}" not-required />

                        <x-form.group.text name="state" label="{{ trans('general.state') }}" required />

                        <x-form.group.select name="country" label="{{ trans_choice('general.countries', 1) }}" :options="trans('countries')" :selected="$warehouse->country" not-required autocomplete="off" />

                        @role('admin|manager|vendor')
                            <x-form.group.select multiple remote name="users" label="{{ trans_choice('inventory::general.users', 2) }}" :options="$users"
                            selected-key="user_ids" remote_action="{{ route('inventory.users.selection') }}" form-group-class="sm:col-span-6" not-required/>
                        @endrole

                        <x-form.group.textarea name="description" label="{{ trans('general.description') }}" not-required/>

                        <x-form.group.toggle name="default_warehouse" label="{{ trans('inventory::general.default_warehouse') }}" :value="$warehouse->default_warehouse" form-group-class="sm:col-span-6" />

                        <x-form.group.toggle name="spoilage_warehouse" label="{{ trans('inventory::general.spoilage_warehouse') }}" :value="$warehouse->spoilage_warehouse" form-group-class="sm:col-span-6" />

                        <div class="relative sm:col-span-6 required">
                        </div>

                    </x-slot>
                </x-form.section>
                @php
                    $warehouse_location = [$warehouse->latitude,$warehouse->longitude,$warehouse->coverage_rang];
                @endphp
                <x-inventory::warehouses.map :initialCoordinates=$warehouse_location></x-inventory::warehouses.map>

                @stack('edit_warehouse_users_start')
                <x-form.group.switch name="enabled" label="{{ trans('general.enabled') }}" />

                <x-form.section>
                    <x-slot name="foot">
                        <x-form.buttons cancel-route="inventory.warehouses.index" />
                    </x-slot>
                </x-form.section>
            </x-form>
        </x-form.container>
    </x-slot>

    <x-script file="inventory/warehouses" />

</x-layouts.admin>
