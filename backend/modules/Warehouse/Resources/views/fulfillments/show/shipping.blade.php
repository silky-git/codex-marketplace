<x-layouts.admin>
    <x-slot name="title">{{ trans('warehouse::fulfillments.page_titles.shipping') . ' : ' . $fulfillment->name }}
    </x-slot>

    <x-slot name="content">
        <x-index.container>
            @can('update-warehouse-fulfillment')
                @if ($fulfillment->permissions->can_be_ready_to_ship)
                    <div class="flex justify-end">
                        <x-link kind="primary"
                            href="{{ route('warehouse.fulfillment.proceedToAction', [
                                'fulfillment' => $fulfillment->id,
                                'status' => \Modules\Warehouse\Enums\DocumentFulfillmentsStatus::SHIPPING->value,
                            ]) }}">
                            {{ trans('warehouse::fulfillments.buttons.start_shipping') }}
                        </x-link>
                    </div>
                @endif
            @endcan

            <x-form id="fulfillment" method="PATCH" class="space-y-12"
                action="{{ route('warehouse.fulfillment.updateShipping', ['fulfillment' => $fulfillment->id]) }}"
                :model="$fulfillment">

                <section>
                    {{-- Customer Info --}}
                    <div class="border-b-2 border-gray-200 pb-2 mb-5">
                        <h2 class="lg:text-lg font-medium text-black">
                            {{ trans('warehouse::fulfillments.headers.customer_info') }}
                        </h2>
                    </div>

                    <div class="grid grid-cols-2 space-y-2">
                        <div class="">
                            <label class="block mb-2 text-sm font-bold text-gray-900 capitalize">
                                {{ trans('warehouse::fulfillments.contact_info.name') }}</label>
                            <span class="bg-gray-50 text-gray-900 text-sm block w-full p-2.5 ">
                                {{ $fulfillment->document->contact_name }}
                            </span>
                        </div>
                        <div class="">
                            <label class="block mb-2 text-sm font-bold text-gray-900 capitalize">
                                {{ trans('warehouse::fulfillments.contact_info.email') }}</label>
                            <span class="bg-gray-50 text-gray-900 text-sm block w-full p-2.5 ">
                                {{ $fulfillment->document->contact_email }}
                            </span>
                        </div>
                        <div class="">
                            <label class="block mb-2 text-sm font-bold text-gray-900 capitalize">
                                {{ trans('warehouse::fulfillments.contact_info.tax_number') }}</label>
                            <span class="bg-gray-50 text-gray-900 text-sm block w-full p-2.5 ">
                                {{ $fulfillment->document->contact_tax_number }}
                            </span>
                        </div>
                        <div class="">
                            <label class="block mb-2 text-sm font-bold text-gray-900 capitalize">
                                {{ trans('warehouse::fulfillments.contact_info.phone') }}</label>
                            <span class="bg-gray-50 text-gray-900 text-sm block w-full p-2.5 ">
                                {{ $fulfillment->document->contact_phone }}
                            </span>
                        </div>
                        <div class="">
                            <label class="block mb-2 text-sm font-bold text-gray-900 capitalize">
                                {{ trans('warehouse::fulfillments.contact_info.zip_code') }}</label>
                            <span class="bg-gray-50 text-gray-900 text-sm block w-full p-2.5 ">
                                {{ $fulfillment->document->contact_zip_code }}
                            </span>
                        </div>
                        <div class="">
                            <label class="block mb-2 text-sm font-bold text-gray-900 capitalize">
                                {{ trans('warehouse::fulfillments.contact_info.address') }}</label>
                            <span class="bg-gray-50 text-gray-900 text-sm block w-full p-2.5 ">
                                {{ $fulfillment->document->contact_address }}
                            </span>
                        </div>
                        <div class="">
                            <label class="block mb-2 text-sm font-bold text-gray-900 capitalize">
                                {{ trans('warehouse::fulfillments.contact_info.city') }}</label>
                            <span class="bg-gray-50 text-gray-900 text-sm block w-full p-2.5 ">
                                {{ $fulfillment->document->contact_city }}
                            </span>
                        </div>
                        <div class="">
                            <label class="block mb-2 text-sm font-bold text-gray-900 capitalize">
                                {{ trans('warehouse::fulfillments.contact_info.state') }}</label>
                            <span class="bg-gray-50 text-gray-900 text-sm block w-full p-2.5 ">
                                {{ $fulfillment->document->contact_state }}
                            </span>
                        </div>
                        <div class="">
                            <label class="block mb-2 text-sm font-bold text-gray-900 capitalize">
                                {{ trans('warehouse::fulfillments.contact_info.country') }}</label>
                            <span class="bg-gray-50 text-gray-900 text-sm block w-full p-2.5 ">
                                {{ $fulfillment->document->contact_country }}
                            </span>
                        </div>
                    </div>

                    {{-- Customer Info Ends --}}
                </section>

                <section>
                    {{-- Delivery Info --}}
                    <div class="border-b-2 border-gray-200 pb-2 mb-5">
                        <h2 class="lg:text-lg font-medium text-black">
                            {{ trans('warehouse::fulfillments.headers.delivery_info') }}
                        </h2>
                    </div>

                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <label class="text-black text-sm font-medium">
                                {{ trans('warehouse::fulfillments.columns.delivery_type') }}
                                <span class="text-red ltr:ml-1 rtl:mr-1">*</span></label>
                            <select data-item="delivery_type" name="delivery_type" required v-model="form.delivery_type"
                                readonly="{{ $fulfillment->permissions->can_be_shipped ? false : true }}"
                                v-model="form.delivery_type"
                                class="w-full text-sm px-3 py-2.5 mt-1 rounded-lg border border-light-gray text-black placeholder-light-gray bg-white disabled:bg-gray-200 focus:outline-none focus:ring-transparent focus:border-purple">
                                @foreach ($delivery_types as $key => $type)
                                    <option @if ($fulfillment->delivery_type == $key) selected @endif
                                        value="{{ $key }}"> {{ $type }} </option>
                                @endforeach
                            </select>
                            <span class="block text-xs whitespace-normal invalid-feedback text-red"
                                v-if="form.errors.has('delivery_type')" v-html="form.errors.get('tracking_number')">
                            </span>
                        </div>
                        <div v-if="form.delivery_type == 'courier'" class="flex flex-col">
                            <label class="text-black text-sm font-medium">
                                {{ trans('warehouse::fulfillments.columns.carrier') }}
                                <span class="text-red ltr:ml-1 rtl:mr-1">*</span></label>
                            <input data-item="form.carrier"
                                class="w-full text-sm px-3 py-2.5 mt-1 rounded-lg border border-light-gray text-black placeholder-light-gray bg-white disabled:bg-gray-200 focus:outline-none focus:ring-transparent focus:border-purple"
                                v-bind:required="form.delivery_type == 'courier'" name="carrier" v-model="form.carrier"
                                value="{{ !is_null($fulfillment->carrier) ? $fulfillment->carrier : '' }}"
                                type="text" autocomplete="off" @if (!$fulfillment->permissions->can_be_shipped) readonly @endif>
                            <span class="block text-xs whitespace-normal invalid-feedback text-red"
                                v-if="form.errors.has('carrier')" v-html="form.errors.get('carrier')">
                            </span>
                        </div>

                        <div v-if="form.delivery_type == 'courier'" class="flex flex-col">
                            <label class="text-black text-sm font-medium">
                                {{ trans('warehouse::fulfillments.columns.tracking_no') }}
                                <span class="text-red ltr:ml-1 rtl:mr-1">*</span></label>
                            <input data-item="form.tracking_number"
                                class="w-full text-sm px-3 py-2.5 mt-1 rounded-lg border border-light-gray text-black placeholder-light-gray bg-white disabled:bg-gray-200 focus:outline-none focus:ring-transparent focus:border-purple"
                                v-bind:required="form.delivery_type == 'courier'" name="tracking_number"
                                v-model="form.tracking_number" type="text" autocomplete="off"
                                value="{{ !is_null($fulfillment->tracking_number) ? $fulfillment->tracking_number : '' }}"
                                @if (!$fulfillment->permissions->can_be_shipped) readonly @endif>
                            <span class="block text-xs whitespace-normal invalid-feedback text-red"
                                v-if="form.errors.has('tracking_number')" v-html="form.errors.get('tracking_number')">
                            </span>
                        </div>
                    </div>

                    {{-- Delivery Info Ends --}}
                </section>

                <section>
                    {{-- Items --}}
                    <div class="border-b-2 border-gray-200 pb-2 mb-5">
                        <h2 class="lg:text-lg font-medium text-black">
                            {{ trans_choice('warehouse::general.items', 2) }}
                        </h2>
                    </div>

                    {{-- Shipping Card --}}
                    <div v-for="(row, index) in form.items" ::key="index"
                        class="p-3 border rounded-xl shadow-sm relative mb-2">
                        <x-table>
                            <x-table.thead>
                                <x-table.tr class="flex items-center px-1">
                                    <x-table.th class="hidden w-3/12 sm:table-cell">
                                        {{ trans('warehouse::fulfillments.columns.name') }}
                                    </x-table.th>

                                    <x-table.th class="hidden w-3/12 text-center sm:table-cell">
                                        {{ trans('warehouse::fulfillments.columns.uom') }}
                                    </x-table.th>

                                    <x-table.th class="hidden w-3/12 text-center sm:table-cell">
                                        {{ trans('warehouse::fulfillments.columns.is_fragile') }}
                                    </x-table.th>

                                    <x-table.th class="hidden w-3/12 text-center sm:table-cell">
                                        {{ trans('warehouse::fulfillments.columns.qty') }}
                                    </x-table.th>
                                </x-table.tr>
                            </x-table.thead>

                            <x-table.tbody>
                                {{-- Row Details --}}
                                <x-table.tr class="relative flex items-center px-1 border-b hover:bg-gray-100 group">
                                    <x-table.td class="hidden w-3/12 sm:table-cell">
                                        <span class="" v-text="row.name"></span>
                                    </x-table.td>

                                    <x-table.td class="hidden w-3/12 sm:table-cell">
                                        <span
                                            class="px-2.5 py-1 text-xs font-medium rounded-xl capitalize bg-status-draft text-text-status-draft"
                                            v-text="row.uom">
                                        </span>
                                    </x-table.td>
                                    <x-table.td class="hidden w-3/12 sm:table-cell">
                                        <span v-if="(row.is_fragile == 1) || (row.is_fragile == true)"
                                            class="px-2.5 py-1 text-xs font-medium rounded-xl capitalize bg-green text-text-status-draft">
                                            {{ trans('general.yes') }}
                                        </span>
                                        <span v-else
                                            class="px-2.5 py-1 text-xs font-medium rounded-xl capitalize bg-status-draft text-text-status-draft">
                                            {{ trans('general.no') }}
                                        </span>
                                    </x-table.td>
                                    <x-table.td class="hidden w-3/12 sm:table-cell">
                                        <span class="" v-text="row.totalQuantity"></span>
                                    </x-table.td>
                                </x-table.tr>
                                {{-- Row Details End --}}

                                {{-- Dimensions --}}
                                <x-table.tr class="relative flex items-center px-1 border-b group">
                                    <x-table.th class="hidden w-4/12 sm:table-cell">
                                        {{ trans('warehouse::fulfillments.columns.height') }}
                                    </x-table.th>
                                    <x-table.th class="hidden w-4/12 sm:table-cell">
                                        {{ trans('warehouse::fulfillments.columns.width') }}
                                    </x-table.th>
                                    <x-table.th class="hidden w-4/12 sm:table-cell">
                                        {{ trans('warehouse::fulfillments.columns.length') }}
                                    </x-table.th>
                                    <x-table.th class="hidden w-4/12 sm:table-cell">
                                        {{ trans('warehouse::fulfillments.columns.weight') }}
                                    </x-table.th>
                                </x-table.tr>
                                <x-table.tr class="relative flex items-center px-1 group">
                                    <x-table.td class="hidden w-4/12 sm:table-cell">
                                        <span class="" v-text="row.height"></span>
                                    </x-table.td>
                                    <x-table.td class="hidden w-4/12 sm:table-cell">
                                        <span class="" v-text="row.width"></span>
                                    </x-table.td>
                                    <x-table.td class="hidden w-4/12 sm:table-cell">
                                        <span class="" v-text="row.length"></span>
                                    </x-table.td>
                                    <x-table.td class="hidden w-4/12 sm:table-cell">
                                        <span class="" v-text="row.weight"></span>
                                    </x-table.td>
                                </x-table.tr>
                                {{-- Dimensions End --}}
                            </x-table.tbody>
                        </x-table>
                    </div>
                    {{-- Shipping Card Ends --}}
                    {{-- Items End --}}
                </section>
                @can('update-warehouse-fulfillment')
                    <x-form.section class="mb-8">
                        @if ($fulfillment->permissions->can_be_shipped)
                            <x-slot name="foot">
                                <x-form.buttons cancel-route="warehouse.fulfillment.index" />
                            </x-slot>
                        @else
                            <x-link kind="secondary" href="{{ route('warehouse.fulfillment.index') }}">
                                {{ trans('general.cancel') }}
                            </x-link>
                        @endif
                    </x-form.section>
                @endcan
            </x-form>
        </x-index.container>

        <input type="hidden" name="fulfillment" id="fulfillment_data" value="{{ json_encode($fulfillment) }}">
        <input type="hidden" name="user_id" id="user_id" value="{{ user_id() }}">
        <input type="hidden" name="user_name" id="user_name" value="{{ user()->name }}">
    </x-slot>

    <x-script folder="warehouse" file="fulfillment-shipping" />
</x-layouts.admin>
