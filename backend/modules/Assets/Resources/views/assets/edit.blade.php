<x-layouts.admin>
    <x-slot name="title">{{ trans('general.title.edit', ['type' => trans_choice('assets::general.assets', 1)]) }}
    </x-slot>

    <x-slot name="content">
        <x-form.container>
            <x-form id="asset" method="PATCH" :route="['assets.assets.update', $asset->id]" :model="$asset">
                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head title="{{ trans('general.general') }}" />
                    </x-slot>

                    <x-slot name="body">
                        <x-form.group.text name="name" label="{{ trans('general.name') }}" />

                        <x-form.group.select add-new name="category_id"
                            label="{{ trans_choice('general.categories', 1) }}" :options="$categories" :path="route('modals.categories.create') . '?type=asset'"
                            :field="['key' => 'id', 'value' => 'name']" form-group-class="sm:col-span-3 el-select-tags-pl-38" not-required />

                        <x-form.group.text name="serial_number" label="{{ trans('assets::assets.serial_number') }}"
                            not-required />

                        <x-form.group.textarea name="description" label="{{ trans('general.description') }}" rows='3'
                            not-required />

                        <x-form.group.file name="attachment" label="{{ trans('general.attachment') }}" :options="['acceptedFiles' => $file_types]"
                            multiple="multiple" not-required />
                    </x-slot>
                </x-form.section>

                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head title="{{ trans('assets::general.pricing_details') }}" />
                    </x-slot>

                    <x-slot name="body">

                        <x-form.group.select remote change="onChangeBill" name="bill_id"
                            label="{{ trans_choice('general.bills', 1) }}" :options="$bills"
                            remote_action="{{ route('assets.bills.index') . '?search=status:received,partial,paid' }}"
                            required />

                        <x-form.group.text disabled name="purchase_date"
                            label="{{ trans('assets::assets.purchase_date') }}" required change="setMinDate" />

                        <x-form.group.date name="in_service_date" id="in_service_date" date-format="Y-m-d"
                            label="{{ trans('assets::assets.in_service_date') }}" min-date="form.purchase_date"
                            min-date-dynamic="min_date" data-value-min not-required />

                        <x-form.group.text name="useful_life" label="{{ trans('assets::assets.useful_life') }}"
                            required />

                        <x-form.group.text disabled name="purchase_amount"
                            label="{{ trans('assets::assets.purchase_amount') }}" required />

                    </x-slot>
                </x-form.section>

                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head title="{{ trans('assets::assets.asset_depreciation') }}" />
                    </x-slot>

                    <x-slot name="body">

                        <x-form.group.text name="salvage_value" label="{{ trans('assets::assets.salvage_value') }}"
                            not-required />

                        <x-form.group.select name="depreciation_method"
                            label="{{ trans_choice('assets::assets.depreciation_method', 1) }}"
                            change="onChangeDepreciationMethod" :options="$deprecation_method" required />


                        <x-form.group.text form-group-class="sm:col-span-2" name="period"
                            label="{{ trans('assets::assets.period') }}" required
                            v-show="depreciation_type == 'straight_line' || depreciation_type == 'declining_balance'" />

                        {{-- @php
                                $period  = ["month" => "Month"];
                            @endphp

                            <x-form.group.select
                            form-group-class="sm:col-span-1 mt-6" name="period_duration"
                            label=""
                            :options="$period"
                            required
                            v-show="depreciation_type == 'straight_line'"
                            />

                            <x-form.group.text name="depreciation_value" label="{{ trans('assets::assets.fixed_depreciation_value') }}"
                            required v-show="depreciation_type == 'straight_line'"/>

                            <x-form.group.date name="depreciation_end_date" id="depreciation_end_date" date-format="Y-m-d"
                            label="{{ trans('assets::assets.depreciation_end_date') }}" required /> --}}

                        @php
                            $period = ['month' => 'Month'];
                        @endphp

                        <x-form.group.select form-group-class="sm:col-span-1 mt-6" name="period_duration" label=""
                            :options="$period" required
                            v-show="depreciation_type == 'straight_line' || depreciation_type == 'declining_balance'" />

                        <x-form.group.text name="depreciation_value"
                            label="{{ trans('assets::assets.fixed_depreciation_value') }}" required
                            v-show="depreciation_type == 'straight_line'" />

                        <x-form.group.text name="depreciation_percentage"
                            label="{{ trans('assets::assets.depreciation_percentage') }}" required
                            v-show="depreciation_type == 'declining_balance'" />

                        <x-form.group.text name="cost_per_unit" label="{{ trans('assets::assets.cost_per_unit') }}"
                            required v-show="depreciation_type == 'units_of_production'" />

                        <x-form.group.text name="unit_name" label="{{ trans('assets::assets.unit_name') }}" required
                            v-show="depreciation_type == 'units_of_production'" />

                        <x-form.group.text name="total_units" label="{{ trans('assets::assets.total_units') }}"
                            required v-show="depreciation_type == 'units_of_production'" />

                        <x-form.group.date name="depreciation_end_date" id="depreciation_end_date" date-format="Y-m-d"
                            label="{{ trans('assets::assets.depreciation_end_date') }}" required />


                    </x-slot>
                </x-form.section>

                @can('update-assets-assets')
                    <x-form.section>
                        <x-slot name="foot">
                            <x-form.buttons cancel-route="assets.assets.index" />
                        </x-slot>
                    </x-form.section>
                @endcan
            </x-form>
        </x-form.container>
    </x-slot>

    <x-script folder="assets" file="assets" />
</x-layouts.admin>
