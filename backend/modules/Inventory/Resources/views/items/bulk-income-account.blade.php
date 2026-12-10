<x-layouts.admin>
    <x-slot name="title">{{ trans('general.title.edit', ['type' => trans_choice('general.items', 1)]) }}</x-slot>

    <x-slot name="content">
        <x-form.container class="lg:w-full">
            <x-form id="item" route="inventory.items.update-income-account">
                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head title="{{ trans('general.general') }}"
                            description="{{ trans('items.form_description.general') }}" />
                    </x-slot>

                    <x-slot name="body">

                        <input type="hidden" value="{{json_encode($items)}}" name="items">

                        <x-form.group.text name="sale_price"
                            v-bind:disabled="sale_information" style="display:none;"/>

                        <x-form.group.text name="purchase_price"
                            v-bind:disabled="purchase_information" style="display:none;"/>


                    </x-slot>
                </x-form.section>

                @can('update-inventory-items')
                    <x-form.section>
                        <x-slot name="foot">
                            <div class="flex gap-3 justify-end">
                                <x-form.buttons cancel-route="inventory.items.index" />
                            </div>
                        </x-slot>
                    </x-form.section>
                @endcan
            </x-form>
        </x-form.container>
    </x-slot>

    @push('scripts_start')
        <script type="text/javascript"></script>
    @endpush

    <x-script file="inventory/items" />
</x-layouts.admin>
