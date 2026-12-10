<x-layouts.admin>
    <x-slot name="title">{{ trans('general.title.new', ['type' => trans_choice('inventory::general.warehouses', 1)]) }}</x-slot>

    <x-slot name="favorite"
        title="{{ trans('general.title.new', ['type' => trans_choice('inventory::general.warehouses', 1)]) }}"
        icon="warehouses"
        route="inventory.warehouses.create"
    ></x-slot>

    <x-slot name="content">
        <x-form.container>
            <x-form id="warehouse" route="inventory.warehouses.store">
                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head title="{{ trans('general.general') }}" />
                    </x-slot>

                    <x-slot name="body">
                        <x-form.group.lang-text name="name" label="{{ trans('general.name') }}" />
                        <div class="relative sm:col-span-3">
                                <x-form.group.select
                                 name="parent_id" :options="buildWarehousOptions($warehouses)"
                                sort-options="false"
                                not-required
                                label="{{ trans('general.parent') . ' ' . trans_choice('general.Inventory Warehouses', 1) }}" />
                        </div>

                        <x-form.group.text name="email" label="{{ trans('general.email') }}" required />

                        <x-form.group.text name="phone" label="{{ trans('general.phone') }}" required />

                        <x-form.group.textarea name="address" v-model="form.address" label="{{ trans('general.address') }}" required />

                        <x-form.group.text name="city" label="{{ trans_choice('general.cities', 1) }}" required />

                        <x-form.group.text name="zip_code" label="{{ trans('general.zip_code') }}" not-required />

                        <x-form.group.text name="state" label="{{ trans('general.state') }}" required />

                        <x-form.group.select name="country" label="{{ trans_choice('general.countries', 1) }}" :options="trans('countries')" :selected="setting('company.country')" not-required autocomplete="off" />

                        @role('admin|manager|vendor')
                            <x-form.group.select multiple remote name="users" label="{{ trans_choice('inventory::general.users', 2) }}" :options="$users"
                            remote_action="{{ route('inventory.users.selection') }}" form-group-class="sm:col-span-6" not-required/>
                        @endrole

                        <x-form.group.textarea name="description" label="{{ trans('general.description') }}" not-required/>

                        <x-form.group.toggle name="default_warehouse" label="{{ trans('inventory::general.default_warehouse') }}" value=false form-group-class="sm:col-span-6" />

                        <x-form.group.toggle name="spoilage_warehouse" label="{{ trans('inventory::general.spoilage_warehouse') }}" value=0 form-group-class="sm:col-span-6" />

                        <x-form.input.hidden name="enabled" value=1 />
                    </x-slot>
                </x-form.section>
                <x-inventory::warehouses.map></x-inventory::warehouses.map>

                @stack('create_warehouse_users_start')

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

