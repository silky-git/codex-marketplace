<x-layouts.admin>
    <x-slot name="title">
        {{ trans('general.title.new', ['type' => trans_choice('inventory::general.manufacturers', 1)]) }}
    </x-slot>

    <x-slot name="favorite"
        title="{{ trans('general.title.new', ['type' => trans_choice('inventory::general.manufacturers', 1)]) }}"
        icon="tune" route="inventory.manufacturers.create"></x-slot>

    <x-slot name="content">
        <x-form.container>
            <x-form id="manufacturer" route="inventory.manufacturers.store">
                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head title="{{ trans('general.general') }}" />
                    </x-slot>

                    <x-slot name="body">
                        <x-form.group.text name="name" label="{{ trans('general.name') }}" />
                        <x-form.group.text name="description" label="{{ trans('general.description') }}" />
       
                        <div class="sm:col-span-3">
                            <x-form.group.select id="item_id" name="item_id"
                                label="{{ trans_choice('inventory::general.items', 1) }}" :options="$items"
                                form-group-class="el-select-tags-pl-38"
                                change="selectedItemChanged" />
                        </div>
                        <x-form.group.number id="quantity" name="quantity" label="{{ trans('general.quantity') }}"
                            @input="selectedItemChanged" />

                    </x-slot>
                </x-form.section>

                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head title="{{ trans('inventory::general.item_components') }}" />
                    </x-slot>

                    <x-slot name="body" class="sm:grid-cols-9 block" override="class">
                        <div v-html="item_components" class="sm:col-span-6">
                        </div>
                    </x-slot>
                </x-form.section>

                <x-form.section>
                    <x-slot name="foot">
                        <x-form.buttons cancel-route="inventory.manufacturers.index" />
                    </x-slot>
                </x-form.section>
            </x-form>
        </x-form.container>
    </x-slot>

    @push('scripts_start')
        <script type="text/javascript">
            var locale = {!! json_encode(app()->getLocale()) !!};
        </script>
    @endpush

    <x-script file="inventory/manufacturer" />

</x-layouts.admin>
