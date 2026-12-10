<x-layouts.admin>
    <x-slot
        name="title">{{ trans('general.title.edit', ['type' => trans_choice('inventory::general.item_groups', 1)]) }}</x-slot>

    <x-slot name="content">
        <x-form.container>
            <x-form id="item-group" method="PATCH" :route="['inventory.item-groups.update', $item_group->id]" :model="$item_group">
                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head title="{{ trans('general.general') }}" />
                    </x-slot>

                    <x-slot name="body">
                        <div class="sm:col-span-3 grid gap-x-8 gap-y-6">
                            <x-form.group.text name="name" label="{{ trans('general.name') }}" />

                            @if ($companyIsVendor)
                                <div class="flex flex-row space-x-2">
                                    <div class="basis-1/2">
                                        <akaunting-select class="required"
                                            :form-classes="[{ 'has-error': form.errors.get('parent_category_id') }]"
                                            :title="'{{ trans_choice('general.main_categories', 1) }}'"
                                            :name="'parent_category_id'" :options="{{ $marketplaceParentCategories }}"
                                            :value="'{{ $parentMarketplaceCategory->id }}'"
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
                                            :value="'{{ $marketplaceCategory->id }}'"
                                            :placeholder="'{{ trans('general.form.select.field', ['field' => trans_choice('general.sub_categories', 1)]) }}'"
                                            @interface="form.marketplace_category_id = $event"
                                            :form-error="form.errors.get('marketplace_category_id')"
                                            :no-data-text="'{{ trans('general.no_data') }}'"
                                            :no-matching-data-text="'{{ trans('general.no_matching_data') }}'">
                                        </akaunting-select>
                                    </div>
                                </div>
                            @else
                                <x-form.group.category type="item" not-required />
                            @endif
                        </div>

                        <div class="sm:col-span-3">
                            <x-form.group.file name="picture" label="{{ trans_choice('general.pictures', 1) }}"
                                not-required form-group-class="sm:col-span-3 sm:row-span-2" />
                        </div>

                        <x-form.group.textarea name="description" label="{{ trans('general.description') }}"
                            not-required />

                        <x-form.group.select multiple add-new name="tax_ids"
                            label="{{ trans_choice('general.taxes', 1) }}" :options="$taxes" :selected="$item_group->items[0]->tax_ids"
                            not-required :path="route('modals.taxes.create')" :field="['key' => 'id', 'value' => 'title']"
                            form-group-class="sm:col-span-3 el-select-tags-pl-38" />

                        <x-form.group.select name="unit" label="{{ trans('inventory::general.unit') }}"
                            :options="$units" :selected="$item_group->items[0]->item->inventory()->value('unit') ?? ''" form-group-class="sm:col-span-3" />

                        <x-form.input.hidden name="type" value="item" />
                    </x-slot>
                </x-form.section>

                <x-form.section>
                    <x-slot name="body">
                        <div class="sm:col-span-6">
                            <x-tabs class="mt-10 mb-5" override="class" active="variants">
                                <x-slot name="navs">
                                    <x-tabs.nav id="variants" name="{{ trans('inventory::items.variants') }}" active
                                        class="relative px-8 text-sm text-black text-center pb-2 cursor-pointer transition-all border-b swiper-slide" />
                                    <x-tabs.nav id="modifiers" name="{{ trans('inventory::items.modifiers') }}"
                                        class="relative px-8 text-sm text-black text-center pb-2 cursor-pointer transition-all border-b swiper-slide" />
                                    <x-tabs.nav id="sideItems" name="{{ trans('inventory::items.sideItems') }}"
                                        class="relative px-8 text-sm text-black text-center pb-2 cursor-pointer transition-all border-b swiper-slide" />
                                </x-slot>
                                <x-slot name="content">
                                    <x-tabs.tab id="variants">
                                        @include('inventory::item-groups.edit_variants')
                                    </x-tabs.tab>

                                    <x-tabs.tab id="modifiers">
                                        @include('inventory::item-groups.edit_modifiers')
                                    </x-tabs.tab>

                                    <x-tabs.tab id="sideItems">
                                        @include('inventory::item-groups.edit_sideItems')
                                    </x-tabs.tab>
                                </x-slot>
                            </x-tabs>

                            <x-tabs class="mt-10 mb-5" override="class" active="price">
                                <x-slot name="navs">
                                    <x-tabs.nav id="price"
                                        name="{{ trans('inventory::items.general_information') }}" active
                                        class="relative px-8 text-sm text-black text-center pb-2 cursor-pointer transition-all border-b swiper-slide" />
                                    <x-tabs.nav id="inventory" name="{{ trans('inventory::general.name') }}"
                                        class="relative px-8 text-sm text-black text-center pb-2 cursor-pointer transition-all border-b swiper-slide" />
                                </x-slot>

                                <x-slot name="content">
                                    <x-tabs.tab id="price">
                                        @include('inventory::item-groups.price')
                                    </x-tabs.tab>

                                    <x-tabs.tab id="inventory">
                                        @include('inventory::item-groups.inventory')
                                    </x-tabs.tab>
                                </x-slot>
                            </x-tabs>
                        </div>
                    </x-slot>
                </x-form.section>

                <x-form.group.switch name="enabled" label="{{ trans('general.enabled') }}" />

                @can('update-inventory-item-groups')
                    <x-form.section>
                        <x-slot name="foot">
                            <x-form.buttons cancel-route="inventory.item-groups.index" />
                        </x-slot>
                    </x-form.section>
                @endcan
            </x-form>
        </x-form.container>
    </x-slot>

    @push('scripts_start')
        <script type="text/javascript">
            var select_variants = {!! json_encode($item_group->variants()->get()) !!};
            var select_modifiers = {!! json_encode($select_modifiers) !!};
            var select_sideItems = {!! json_encode($select_sideItems) !!};

            var items_group = {!! json_encode($items) !!};
        </script>
    @endpush

    @push('scripts_start')
        <script type="text/javascript">
            var barcode_type = '{{ setting('inventory.barcode_type') }}'
            var text_can_not_negative = "{{ trans('inventory::items.can_not_be_negative') }}";
            let subcategories = {!! json_encode($subcategories) !!};
        </script>
    @endpush

    <x-script file="inventory/item_groups" />
</x-layouts.admin>
