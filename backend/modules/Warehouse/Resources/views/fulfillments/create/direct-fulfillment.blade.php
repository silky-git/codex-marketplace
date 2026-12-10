<x-layouts.admin>
    <x-slot name="title">{{ trans_choice('warehouse::fulfillments.name', 1) . ' : ' }}</x-slot>

    <x-slot name="content">
        <x-index.container>
            <x-form id="fulfillment" method="POST" :action="route('warehouse.fulfillment.store.direct-option', ['company_id' => company_id()])" :model="$document">
                {{-- Details --}}
                <input type="hidden" name="document_type" value="{{$documentType ?? null}}">
                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head title="{{ trans('warehouse::fulfillments.columns.details') }}" />
                    </x-slot>

                    <x-slot name="body">
                        <x-form.group.text name="name" label="{{ trans('general.name') }}" value="{{$document->document_number ?? null}}"/>
                        <div class="sm:col-span-3">
                            <label class="text-sm"
                                for="warehouse">{{ trans('warehouse::fulfillments.components.warehouse') }}
                                <span class="ml-1 text-red">*</span></label>
                            <select name="warehouse" id="warehouse" v-model="form.warehouse" required
                                class="w-full text-sm px-3 py-2.5 mt-1 rounded-lg border border-light-gray text-black placeholder-light-gray bg-white disabled:bg-gray-200 focus:outline-none focus:ring-transparent focus:border-purple">
                                @foreach (fulfillment_warehouses() as $key => $warehouse)
                                    <option value="{{ $key }}"
                                        @if ($loop->first) selected @endif>
                                        {{ $warehouse }}</option>
                                @endforeach
                            </select>
                        </div>
                    </x-slot>
                </x-form.section>
                {{-- Details End --}}
                {{-- Shipping --}}
                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head title="{{ trans('warehouse::fulfillments.headers.delivery_info') }}" />
                    </x-slot>

                    <x-slot name="body">
                        {{-- Delivery Info --}}
                        <div class="sm:col-span-3">
                            <label class="text-black text-sm font-medium">
                                {{ trans('warehouse::fulfillments.columns.delivery_type') }}
                                <span class="text-red ltr:ml-1 rtl:mr-1">*</span></label>
                            <select data-item="delivery_type" name="delivery_type" required v-model="delivery_type"
                                v-model="delivery_type"
                                class="w-full text-sm px-3 py-2.5 mt-1 rounded-lg border border-light-gray text-black placeholder-light-gray bg-white disabled:bg-gray-200 focus:outline-none focus:ring-transparent focus:border-purple">
                                @foreach ($delivery_types as $key => $type)
                                    <option value="{{ $key }}"> {{ $type }} </option>
                                @endforeach
                            </select>
                            <span class="block text-xs whitespace-normal invalid-feedback text-red"
                                v-if="form.errors.has('delivery_type')" v-html="form.errors.get('tracking_number')">
                            </span>
                        </div>
                        <div v-if="delivery_type == 'courier'" class="flex flex-col sm:col-span-3">
                            <label class="text-black text-sm font-medium">
                                {{ trans('warehouse::fulfillments.columns.carrier') }}
                                <span class="text-red ltr:ml-1 rtl:mr-1">*</span></label>
                            <input data-item="form.carrier"
                                class="w-full text-sm px-3 py-2.5 mt-1 rounded-lg border border-light-gray text-black placeholder-light-gray bg-white disabled:bg-gray-200 focus:outline-none focus:ring-transparent focus:border-purple"
                                v-bind:required="form.delivery_type == 'courier'" name="carrier" v-model="form.carrier"
                                value="" type="text" autocomplete="off">
                            <span class="block text-xs whitespace-normal invalid-feedback text-red"
                                v-if="form.errors.has('carrier')" v-html="form.errors.get('carrier')">
                            </span>
                        </div>

                        <div v-if="delivery_type == 'courier'" class="flex flex-col sm:col-span-3">
                            <label class="text-black text-sm font-medium">
                                {{ trans('warehouse::fulfillments.columns.tracking_no') }}
                                <span class="text-red ltr:ml-1 rtl:mr-1">*</span></label>
                            <input data-item="form.tracking_number"
                                class="w-full text-sm px-3 py-2.5 mt-1 rounded-lg border border-light-gray text-black placeholder-light-gray bg-white disabled:bg-gray-200 focus:outline-none focus:ring-transparent focus:border-purple"
                                v-bind:required="form.delivery_type == 'courier'" name="tracking_number"
                                v-model="form.tracking_number" type="text" autocomplete="off" value="">
                            <span class="block text-xs whitespace-normal invalid-feedback text-red"
                                v-if="form.errors.has('tracking_number')" v-html="form.errors.get('tracking_number')">
                            </span>
                        </div>
                    </x-slot>
                </x-form.section>
                {{-- Shipping End --}}
                {{-- Pack Units --}}
                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head title="{{ trans('warehouse::fulfillments.columns.pack_units') }}" />
                    </x-slot>

                    <x-slot name="body" class="space-y-3">
                        <div class="flex justify-start sm:col-span-2">
                            <x-button kind="primary" @click="createNewPack" v-if="canAddNewPack">
                                {{ trans('warehouse::fulfillments.buttons.add_new_pack') }}
                            </x-button>
                        </div>

                        {{-- Pack Card --}}
                        <div v-for="(row, index) in form.items" ::key="index"
                            class="p-3 border rounded-xl shadow-sm relative sm:col-span-6">
                            {{-- Remove Card Button --}}
                            <button v-if="row.is_packed == 0" type="button" @click="removePack(index)"
                                class="absolute right-2  rounded-lg text-sm font-medium h-6 bg-red hover:bg-red-700 text-white disabled:bg-red-100">
                                <span class="m-auto material-icons-outlined">clear</span>
                            </button>
                            {{-- Remove Card Button Ends --}}
                            <x-table>
                                <x-table.thead>
                                    <x-table.tr class="flex items-center px-1">
{{--                                        <x-table.th class="hidden w-4/12 sm:table-cell">--}}
{{--                                            {{ trans('warehouse::fulfillments.columns.name') }}--}}
{{--                                            <span class="text-red-700 font-bold">*</span>--}}
{{--                                        </x-table.th>--}}

                                        <x-table.th class="hidden w-2/12 text-center sm:table-cell">
                                            {{ trans('warehouse::fulfillments.columns.uom') }}
                                            <span class="text-red-700 font-bold">*</span>
                                        </x-table.th>

                                        <x-table.th class="hidden w-2/12 text-center sm:table-cell">
                                            {{ trans('warehouse::fulfillments.columns.is_fragile') }}
                                        </x-table.th>

                                        <x-table.th class="hidden w-2/12 text-center sm:table-cell">
                                            {{ trans('warehouse::fulfillments.columns.pack') }}
                                        </x-table.th>

                                        <x-table.th class="hidden w-2/12 text-center sm:table-cell">
                                            {{ trans('warehouse::fulfillments.columns.view') }}
                                        </x-table.th>
                                    </x-table.tr>
                                </x-table.thead>

                                <x-table.tbody>
                                    {{-- Row Details --}}
                                    <x-table.tr
                                        class="relative flex items-center px-1 border-b hover:bg-gray-100 group">
{{--                                        <x-table.td class="hidden w-4/12 sm:table-cell">--}}
{{--                                            <div class="flex flex-col">--}}
{{--                                                <input data-item="name" v-bind:disabled="row.is_packed == 1"--}}
{{--                                                    class="w-full text-sm px-3 py-2.5 mt-1 rounded-lg border border-light-gray text-black placeholder-light-gray bg-white disabled:bg-gray-200 focus:outline-none focus:ring-transparent focus:border-purple"--}}
{{--                                                    required="required" name="items[][name]" v-model="row.name"--}}
{{--                                                    type="text" autocomplete="off" disabled>--}}
{{--                                                <span class="block text-xs whitespace-normal invalid-feedback text-red"--}}
{{--                                                    v-if="form.errors.has('items.' + index + '.name')"--}}
{{--                                                    v-html="form.errors.get('items.' + index + '.name')">--}}
{{--                                                </span>--}}
{{--                                            </div>--}}
{{--                                        </x-table.td>--}}

                                        <x-table.td class="hidden w-2/12 sm:table-cell">
                                            <div>
                                                <select data-item="uom" name="items[][uom]" required
                                                    v-bind:disabled="row.is_packed == 1" v-model="row.uom"
                                                    class="w-full text-sm px-3 py-2.5 mt-1 rounded-lg border border-light-gray text-black placeholder-light-gray bg-white disabled:bg-gray-200 focus:outline-none focus:ring-transparent focus:border-purple">
                                                    @foreach ($uom as $key => $type)
                                                        <option value="{{ $key }}"> {{ $type }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <span class="block text-xs whitespace-normal invalid-feedback text-red"
                                                    v-if="form.errors.has('items.' + index + '.uom')"
                                                    v-html="form.errors.get('items.' + index + '.uom')">
                                                </span>
                                            </div>
                                        </x-table.td>
                                        <x-table.td class="hidden w-2/12 sm:table-cell">
                                            <div class="flex justify-center">
                                                <input type="checkbox" class="m-auto" name="items[][is_fragile]"
                                                    v-bind:disabled="row.is_packed == 1" data-item="is_fragile"
                                                    @change="isFragile" v-bind:data-index="index" value="0">
                                            </div>
                                        </x-table.td>

                                        <x-table.td class="hidden w-2/12 sm:table-cell">
                                            <div class="flex justify-center">
                                                <input type="checkbox" class="m-auto" name="items[][is_packed]"
                                                    v-bind:disabled="row.is_packed == 1" data-item="is_packed"
                                                    v-bind:id="index + '_is_packed'" v-bind:data-index="index"
                                                    @change="checkIsPacked" value="0">
                                            </div>
                                        </x-table.td>

                                        <x-table.td class="hidden w-2/12 sm:table-cell">
                                            <button type="button" class="flex justify-center"
                                                @click="showVisibility(index)">
                                                <span v-if="row.show_properties"
                                                    class="mr-auto text-base font-bold material-icons-outlined">visibility</span>
                                                <span v-if="!row.show_properties"
                                                    class="mr-auto text-base font-bold material-icons-outlined">visibility_off</span>
                                            </button>
                                        </x-table.td>
                                    </x-table.tr>
                                    {{-- Row Details End --}}

                                    {{-- Dimensions --}}
                                    <x-table.tr v-if="row.show_properties"
                                        class="relative flex items-center px-1 border-b hover:bg-gray-100 group">
                                        <x-table.td class="hidden w-4/12 sm:table-cell">
                                            <x-form.group.number min="0" not-required name="items[][height]"
                                                data-item="height" v-model="row.height"
                                                v-bind:disabled="row.is_packed == 1"
                                                label="{{ trans('warehouse::fulfillments.columns.height') }}" />
                                        </x-table.td>
                                        <x-table.td class="hidden w-4/12 sm:table-cell">
                                            <x-form.group.number min="0" not-required name="items[][width]"
                                                data-item="width" v-model="row.width"
                                                v-bind:disabled="row.is_packed == 1"
                                                label="{{ trans('warehouse::fulfillments.columns.width') }}" />
                                        </x-table.td>
                                        <x-table.td class="hidden w-4/12 sm:table-cell">
                                            <x-form.group.number min="0" not-required name="items[][length]"
                                                data-item="length" v-model="row.length"
                                                v-bind:disabled="row.is_packed == 1"
                                                label="{{ trans('warehouse::fulfillments.columns.length') }}" />
                                        </x-table.td>
                                        <x-table.td class="hidden w-4/12 sm:table-cell">
                                            <x-form.group.number min="0" not-required name="items[][weight]"
                                                data-item="weight" v-model="row.weight"
                                                v-bind:disabled="row.is_packed == 1"
                                                label="{{ trans('warehouse::fulfillments.columns.weight') }}" />
                                        </x-table.td>
                                    </x-table.tr>
                                    {{-- Dimensions End --}}

                                    {{-- Row Items --}}
                                    <table class="table-fixed w-full" v-if="row.show_properties">
                                        <thead>
                                            <tr class="flex items-center px-1">
                                                <th
                                                    class="hidden w-4/12 text-center sm:table-cell ltr:pr-6 rtl:pl-6 ltr:text-left rtl:text-right py-3 text-xs font-medium text-black tracking-wider">
                                                    {{ trans('warehouse::fulfillments.columns.item_name') }}
                                                </th>
                                                <th
                                                    class="hidden w-4/12 text-center sm:table-cell ltr:pr-6 rtl:pl-6 ltr:text-left rtl:text-right py-3 text-xs font-medium text-black tracking-wider">
                                                    {{ trans('warehouse::fulfillments.columns.allowable_qty') }}</th>
                                                <th
                                                    class="hidden w-4/12 text-center sm:table-cell ltr:pr-6 rtl:pl-6 ltr:text-left rtl:text-right py-3 text-xs font-medium text-black tracking-wider">
                                                    {{ trans('warehouse::fulfillments.columns.packed_qty') }}
                                                    <span class="text-red-700 font-bold">*</span>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(item, item_index) in row.items" ::key="item_index"
                                                class="relative flex items-center px-1 border-b hover:bg-gray-100 group">
                                                <td
                                                    class="hidden w-4/12 sm:table-cell ltr:pr-6 rtl:pl-6 ltr:text-left rtl:text-right cursor-pointer py-4 whitespace-nowrap text-sm font-normal text-black truncate">
                                                    @{{ item.name }}</td>
                                                <td
                                                    class="hidden w-4/12 sm:table-cell ltr:pr-6 rtl:pl-6 ltr:text-left rtl:text-right cursor-pointer py-4 whitespace-nowrap text-sm font-normal text-black truncate">
                                                    @{{ item.allowed_quantity }}</td>
                                                <td
                                                    class="hidden w-4/12 sm:table-cell ltr:pr-6 rtl:pl-6 ltr:text-left rtl:text-right cursor-pointer py-4 whitespace-nowrap text-sm font-normal text-black truncate">
                                                    <x-form.group.number min="0" required
                                                        v-bind:disabled="row.is_packed == 1 || item.allowed_quantity == item.packed_quantity"
                                                        @change="checkPackedQuantity(item_index, index)"
                                                        v-model="item.packed_quantity" />
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    {{-- Row Items End --}}
                                </x-table.tbody>
                            </x-table>
                        </div>
                        {{-- Pack Card Ends --}}

                    </x-slot>
                </x-form.section>
                {{-- Pack Units End --}}
                @can('create-warehouse-fulfillment')
                    <x-form.section class="mb-8">
                        <x-slot name="foot">
                            <x-form.buttons cancel-route="sales-purchase-orders.sales-orders.index" />
                        </x-slot>
                    </x-form.section>
                @endcan
            </x-form>
            <input type="hidden" id="document-details" value="{{ json_encode($document, true) }}">
        </x-index.container>
    </x-slot>
    <x-script folder="warehouse" file="fulfillment-direct-option" />
</x-layouts.admin>
