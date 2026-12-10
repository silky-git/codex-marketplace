<x-layouts.admin>
    <x-slot name="title">{{ trans('general.title.new', ['type' => trans_choice('general.items', 1)]) }}</x-slot>

    <x-slot name="favorite" title="{{ trans('general.title.new', ['type' => trans_choice('general.items', 1)]) }}"
        icon="inventory_2" route="inventory.items.create"></x-slot>

    <x-slot name="content">
        <x-form.container>
            <x-form id="item" route="inventory.items.store">
                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head title="{{ trans('general.general') }}"
                            description="{!! trans('items.form_description.general', ['url' => route('apps.app.show', 'inventory')]) !!}" />
                    </x-slot>

                    <x-slot name="body">
                        @unless ($companyIsVendor)
                            <x-form.group.radio name="type" label="{{ trans_choice('general.types', 1) }}"
                                :options="[
                                    'product' => trans_choice('general.products', 1),
                                    'service' => trans_choice('general.services', 1),
                                ]" checked="product" @input="onType($event)" />
                        @endunless


                        <div class="sm:col-span-3 grid  gap-y-6">
                            <x-form.group.lang-text name="name" label="{{ trans('general.name') }}" />

                            @if ($companyIsVendor)
                                <x-form.group.toggle name="enabled" label="{{ trans('general.enabled') }}" />
                            @endif
                            @if ($companyIsVendor)
                                <div class="flex flex-row space-x-2">
                                    <div class="basis-1/2">
                                        <akaunting-select class="required"
                                            :form-classes="[{ 'has-error': form.errors.get('parent_category_id') }]"
                                            :title="'{{ trans_choice('general.main_categories', 1) }}'"
                                            :name="'parent_category_id'" :options="{{ $marketplaceParentCategories }}"
                                            :placeholder="'{{ trans('general.form.select.field', ['field' => trans_choice('general.main_categories', 1)]) }}'"
                                            @interface="form.parent_category_id = $event"
                                            @change="onChangeParentCategory('{{ route('marketplace.subcategories', '') }}')"
                                            :form-error="form.errors.get('parent_category_id')"
                                            :no-data-text="'{{ trans('general.no_data') }}'"
                                            :no-matching-data-text="'{{ trans('general.no_matching_data') }}'">
                                        </akaunting-select>
                                    </div>

                                    <div class="basis-1/2">
                                        <akaunting-select class="required"
                                            :form-classes="[{ 'has-error': form.errors.get('marketplace_category_id') }]"
                                            :title="'{{ trans_choice('general.sub_categories', 1) }}'"
                                            :name="'marketplace_category_id'" :options="subcategories"
                                            :placeholder="'{{ trans('general.form.select.field', ['field' => trans_choice('general.sub_categories', 1)]) }}'"
                                            @interface="form.marketplace_category_id = $event"
                                                          @change="onChangeSubCategory('{{ route('marketplace.get-related-items', '') }}', $event)"

                                                          :form-error="form.errors.get('marketplace_category_id')"
                                            :no-data-text="'{{ trans('general.no_data') }}'"
                                            :no-matching-data-text="'{{ trans('general.no_matching_data') }}'">
                                        </akaunting-select>
                                    </div>
                                </div>
                            @else
                                <x-form.group.category type="item" not-required changeAction="changeCategory" />
                            @endif
                        </div>

                        <div class="sm:col-span-3">
                            <x-form.group.file name="picture" label="{{ trans_choice('general.pictures', 1) }}"
                                not-required form-group-class="sm:col-span-3 sm:row-span-2" />
                        </div>

                            @if ($companyIsVendor)
                                <div class="sm:col-span-3">
                                    <akaunting-select :multiple="true"
                                        :form-classes="[{ 'has-error': form.errors.get('alternative_items') }]"
                                        :title="'{{ trans_choice('general.alternative_items', 1) }}'"
                                        :name="'alternative_items'" :options="alternative_items"
                                        :placeholder="'{{ trans('general.form.select.field', ['field' => trans_choice('general.alternative_items', 1)]) }}'"
                                        @interface="form.alternative_items = $event"
                                        :form-error="form.errors.get('alternative_items')"
                                        :no-data-text="'{{ trans('general.no_data') }}'"
                                        :no-matching-data-text="'{{ trans('general.no_matching_data') }}'">
                                    </akaunting-select>
                                </div>
                            @endif

                        <x-form.group.textarea name="description" label="{{ trans('general.description') }}"
                            not-required />

                        <x-form.group.textarea name="short_description" label="{{ trans('general.short_description') }}"
                            not-required />

                        @if (isVendor())
                            <x-form.group.number name="minimum_quantity"
                                label="{{ trans('items.minimum_quantity') }}" />
                            <x-form.group.number name="maximum_quantity"
                                label="{{ trans('items.maximum_quantity') }}" />
                        @endif
                    </x-slot>



                </x-form.section>

                <div v-if="showBatchNumber == false">
                    <x-form.section>
                        <x-slot name="head">
                            <x-form.section.head title="{{ trans('items.billing') }}"
                                description="{{ trans('items.form_description.billing') }}" />
                        </x-slot>

                        <x-slot name="body">
                            <x-form.group.checkbox name="sale_information" id="item-sale-information"
                                v-show="form.add_variants == false" :options="['sale' => trans('items.sale_information')]"
                                @input="onInformation($event, 'sale')" form-group-class="sm:col-span-3"
                                checkbox-class="sm:col-span-6" />

                            <x-form.group.checkbox name="purchase_information" id="item-purchase-information"
                                v-show="form.add_variants == false" :options="['sale' => trans('items.purchase_information')]"
                                @input="onInformation($event, 'purchase')" form-group-class="sm:col-span-3"
                                checkbox-class="sm:col-span-6" />

                            <x-form.group.text name="sale_price" label="{{ trans('items.sale_price') }}"
                                v-show="form.add_variants == false" v-bind:disabled="sale_information" />

                            <x-form.group.text name="purchase_price" label="{{ trans('items.purchase_price') }}"
                                v-show="form.add_variants == false" v-bind:disabled="purchase_information" />

                            <x-form.group.select multiple add-new name="tax_ids"
                                label="{{ trans_choice('general.taxes', 1) }}" :options="$taxes" :selected="setting('default.tax') ? [setting('default.tax')] : null"
                                not-required :path="route('modals.taxes.create')" :field="['key' => 'id', 'value' => 'title']"
                                form-group-class="sm:col-span-3 el-select-tags-pl-38" />

                        </x-slot>
                    </x-form.section>

                    <x-form.section>
                        <x-slot name="body">
                            <div class="sm:col-span-3" v-if="showBatchNumber">
                                <x-form.group.text name="batch_number"
                                    label="{{ trans_choice('general.batch_number', 1) }}" not-required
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

                    @can('read-inventory-modifiers')
                        <x-form.section>
                            <x-slot name="head">
                                <x-form.section.head title="{{ trans('items.additional') }}"
                                    description="{{ trans('inventory::general.description') }}" />
                            </x-slot>

                            <x-slot name="body">

                                <x-form.group.select multiple name="modifiers_group_ids"
                                    label="{{ trans_choice('inventory::general.modifiers-group', 1) }}" :options="$modifiers_groups"
                                    not-required form-group-class="sm:col-span-3 el-select-tags-pl-38"
                                    {{-- change="onSelectModifierGroup($event)" --}} />

                                {{-- Based on the reqeust from above we will only show the selected modifiers from the group --}}

                                {{-- <x-form.group.select multiple  name="modifiers_ids" label="{{ trans_choice('inventory::general.modifiers', 1) }}"
                        :options="$modifiers"
                        not-required form-group-class="sm:col-span-3 el-select-tags-pl-38" /> --}}

                                {{-- @{{ form }} --}}

                            </x-slot>
                        </x-form.section>
                    @endcan

                    @if (in_array((string) setting('pos.exhibition.enable_exhibition_integration', 0), ['true', '1'], true))
                        <x-form.section>
                            <x-slot name="head">
                                <x-form.section.head title="{{ trans('pos::settings.exhibition_integration.title') }}"
                                    description="" />
                            </x-slot>

                            <x-slot name="body">

                                <x-form.group.text name="tariffCode"
                                    label="{{ trans_choice('general.tariff_code', 1) }}" />


                                <x-form.group.text name="tariffCodeDescriptionArabic"
                                    label="{{ trans_choice('general.tariff_code_description_arabic', 1) }}" />


                                <x-form.group.text name="customsDuty"
                                    label="{{ trans_choice('general.customs_duty', 1) }}" />



                            </x-slot>
                        </x-form.section>
                    @endif

                    <x-form.section>
                        <x-slot name="head">
                            <x-form.section.head title="{{ trans('inventory::general.name') }}"
                                description="{{ trans('inventory::general.description') }}" />
                        </x-slot>

                        <x-slot name="body">
                            <x-form.group.checkbox name="returnable" id="item-returable" :options="['1' => trans('inventory::general.returnable')]"
                                @input="onCanReturnable($event)" form-group-class="sm:col-span-2"
                                checkbox-class="sm:col-span-6" />

                            <x-form.group.checkbox name="track_inventory" id="item-track-inventory" :options="['1' => trans('inventory::items.track_inventory')]"
                                @input="onCanTrack($event)" form-group-class="sm:col-span-2"
                                checkbox-class="sm:col-span-6" />

                                    <x-form.group.checkbox name="is_raw_material" id="item-track-inventory" :options="['1' => trans('inventory::items.is_raw_material')]"
                                        @input="onIsRawMaterial($event)" form-group-class="sm:col-span-2"
                                        checkbox-class="sm:col-span-6" />

                                        <x-form.group.checkbox name="is_made_in_saudi" id="item-made-in-saudi" :options="['1' => trans('items.made_in_saudi')]"
                                            @input="onMadeInSaudi($event)" form-group-class="sm:col-span-2"
                                            checkbox-class="sm:col-span-6" />

                            <x-form.group.checkbox name="add_variants" id="item-add-variants" :options="['1' => trans('inventory::items.add_variants')]"
                                @input="onCanVariants($event)" v-show="form.track_inventory == true"
                                form-group-class="sm:col-span-2" checkbox-class="sm:col-span-6" />

                        </x-slot>
                    </x-form.section>

                    <x-form.section v-if="form.track_inventory == true">
                        <x-slot name="body">

                            <x-form.group.text name="sku" label="{{ trans('inventory::general.sku') }}"
                                v-show="form.track_inventory == true"
                                form-group-class="sm:col-span-3" />

                            <x-form.group.select name="unit" label="{{ trans('inventory::general.unit') }}"
                                :options="$units" :selected="setting('inventory.default_unit')" v-show="form.track_inventory == true"
                                form-group-class="sm:col-span-3" />

                            <x-form.group.text name="barcode" label="{{ trans('inventory::general.barcode') }}"
                                v-show="form.track_inventory == true"
                                form-group-class="sm:col-span-3" not-required />

                            <div class="sm:col-span-6" style="width: 150%">
                                    @include('inventory::items.item')

                                <div v-if="form.add_variants == true">
                                    @include('inventory::items.group')
                                </div>
                            </div>
                        </x-slot>
                    </x-form.section>
                </div>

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
        </script>
    @endpush

    <x-script file="inventory/items" />
</x-layouts.admin>
