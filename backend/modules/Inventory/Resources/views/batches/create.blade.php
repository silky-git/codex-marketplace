<x-layouts.admin>
    <x-slot name="title">{{ trans('general.title.new', ['type' => trans_choice('general.batch', 1)]) }}</x-slot>


    <x-slot name="content">
        <x-form.container>
            <x-form id="batch" route="inventory.items.store-batch">

                <x-form.section>
                    <x-slot name="body">

                        @if (isset($item))
                            <input type="hidden" name="item_id" value="{{ $item->id }}">
                        @else
                            <x-form.group.select name="item_id" id="item_id" remote
                                label="{{ trans_choice('inventory::general.items', 1) }}" :options="$items"
                                remote_action="{{ route('inventory.items.index') }}"
                                form-group-class="sm:col-span-3 el-select-tags-pl-38" change="changeItem" />
                        @endif

                    </x-slot>
                </x-form.section>

                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head title="{{ trans('items.billing') }}"
                            description="{{ trans('items.form_description.billing') }}" />
                    </x-slot>

                    <x-slot name="body">

                        <x-form.group.checkbox name="sale_information" id="item-sale-information" :options="['sale' => trans('items.sale_information')]"
                            @input="onInformation($event, 'sale')" form-group-class="sm:col-span-3"
                            checkbox-class="sm:col-span-6" />

                        <x-form.group.checkbox name="purchase_information" id="item-purchase-information"
                            :options="['sale' => trans('items.purchase_information')]" @input="onInformation($event, 'purchase')"
                            form-group-class="sm:col-span-3" checkbox-class="sm:col-span-6" />

                        <x-form.group.text name="sale_price" label="{{ trans('items.sale_price') }}"
                            v-bind:disabled="sale_information" />

                        <x-form.group.text name="purchase_price" label="{{ trans('items.purchase_price') }}"
                            v-bind:disabled="purchase_information" />

                    </x-slot>
                </x-form.section>

                <x-form.section>
                    <x-slot name="body">
                        <div class="sm:col-span-3">
                            <x-form.group.text name="batch_number" label="{{ trans_choice('general.batch_number', 1) }}"
                                form-group-class="sm:col-span-3 sm:row-span-2" :value="rand(0, 999999999999)" />
                        </div>

                        <x-form.group.date name="production_date" id="production_date" date-format="Y-m-d"
                            label="{{ trans('items.production_date') }}" not-required />

                        <x-form.group.date name="expire_date" id="expire_date" date-format="Y-m-d"
                            label="{{ trans('items.expire_date') }}" not-required />

                        <x-form.group.date name="receive_date" id="receive_date" date-format="Y-m-d"
                            label="{{ trans('items.receive_date') }}" not-required />
                    </x-slot>
                </x-form.section>

                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head title="{{ trans('inventory::general.name') }}"
                            description="{{ trans('inventory::general.description') }}" />
                    </x-slot>
                </x-form.section>
                <x-form.section>
                    <x-slot name="body">
                        <akaunting-select class="sm:col-span-3"
                            :title="'{{ trans_choice('inventory::general.unit', 1) }}'"
                            :placeholder="'{{ trans('general.form.select.field', ['field' => trans_choice('inventory::general.unit', 1)]) }}'"
                            name="unit" :options="{{ json_encode($units) }}" :value="form.unit"
                            @change="(value)=>(form.unit=value)">
                        </akaunting-select>

                        <x-form.group.text name="barcode" label="{{ trans('inventory::general.barcode') }}"
                            form-group-class="sm:col-span-3" not-required :value="setting('inventory.barcode_prefix') ?? '' . '' . rand(0, 999999999999)" />

                        <input type="hidden" name="track_inventory" value="true">

                        <div class="sm:col-span-6" style="width: 140%">
                            <div>
                                @include('inventory::items.item')
                            </div>
                        </div>
                    </x-slot>
                </x-form.section>

                <x-form.section>
                    <x-slot name="foot">
                        <x-form.buttons cancel-route="inventory.items.index" />
                    </x-slot>
                </x-form.section>
            </x-form>
        </x-form.container>
    </x-slot>

    @push('scripts_start')
        <script type="text/javascript">
            var barcode_type = '{{ setting('inventory.barcode_type') }}';
            let subcategories = null
            var barcode_prefix = {!! json_encode(setting('inventory.barcode_prefix')) !!};
            var default_unit = '{{ $defaultUnit ?? setting('inventory.default_unit') }}'
        </script>
    @endpush

    <x-script file="inventory/batches" />
</x-layouts.admin>
