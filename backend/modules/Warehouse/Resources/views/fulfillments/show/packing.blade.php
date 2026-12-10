<x-layouts.admin>
    <x-slot name="title">{{ trans('warehouse::fulfillments.page_titles.packing') . ' : ' . $fulfillment->name }}
    </x-slot>

    <x-slot name="content">
        <x-index.container>

            @can('update-warehouse-fulfillment')
                @if ($fulfillment->permissions->can_be_ready_to_pack)
                    <div class="flex justify-end">
                        <x-link kind="primary"
                            href="{{ route('warehouse.fulfillment.proceedToAction', [
                                'fulfillment' => $fulfillment->id,
                                'status' => \Modules\Warehouse\Enums\DocumentFulfillmentsStatus::PACKING->value,
                            ]) }}">
                            {{ trans('warehouse::fulfillments.buttons.start_packing') }}
                        </x-link>
                    </div>
                @endif

                @if ($fulfillment->permissions->can_be_packed)
                    <div class="flex justify-start">
                        <x-button kind="primary" @click="createNewPack" v-if="canAddNewPack">
                            {{ trans('warehouse::fulfillments.buttons.add_new_pack') }}
                        </x-button>
                    </div>
                @endif
            @endcan

            <x-form id="fulfillment" method="PATCH" class="space-y-3"
                action="{{ route('warehouse.fulfillment.updatePacking', ['fulfillment' => $fulfillment->id]) }}"
                :model="$fulfillment">

                {{-- Pack Card --}}
                <div v-for="(row, index) in form.items" ::key="index" class="p-3 border rounded-xl shadow-sm relative">
                    {{-- Remove Card Button --}}
                    @if ($fulfillment->permissions->can_be_packed)
                        <button v-if="row.is_packed == 0" type="button" @click="removePack(index)"
                            class="absolute right-2  rounded-lg text-sm font-medium h-6 bg-red hover:bg-red-700 text-white disabled:bg-red-100">
                            <span class="m-auto material-icons-outlined">clear</span>
                        </button>
                    @endif
                    {{-- Remove Card Button Ends --}}
                    <x-table>
                        <x-table.thead>
                            <x-table.tr class="flex items-center px-1">
                                <x-table.th class="hidden w-4/12 sm:table-cell">
                                    {{ trans('warehouse::fulfillments.columns.name') }}
                                    <span class="text-red-700 font-bold">*</span>
                                </x-table.th>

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
                            <x-table.tr class="relative flex items-center px-1 border-b hover:bg-gray-100 group">
                                <x-table.td class="hidden w-4/12 sm:table-cell">
                                    <div class="flex flex-col">
                                        <input data-item="name" v-bind:disabled="row.is_packed == 1"
                                            class="w-full text-sm px-3 py-2.5 mt-1 rounded-lg border border-light-gray text-black placeholder-light-gray bg-white disabled:bg-gray-200 focus:outline-none focus:ring-transparent focus:border-purple"
                                            required="required" name="items[][name]" v-model="row.name" type="text"
                                            autocomplete="off" @if (!$fulfillment->permissions->can_be_packed) readonly @endif>
                                        <span class="block text-xs whitespace-normal invalid-feedback text-red"
                                            v-if="form.errors.has('items.' + index + '.name')"
                                            v-html="form.errors.get('items.' + index + '.name')">
                                        </span>
                                    </div>
                                </x-table.td>

                                <x-table.td class="hidden w-2/12 sm:table-cell">
                                    <div>
                                        <select data-item="uom" name="items[][uom]" required
                                            v-bind:disabled="row.is_packed == 1" v-model="row.uom"
                                            @if (!$fulfillment->permissions->can_be_packed) disabled @endif
                                            class="w-full text-sm px-3 py-2.5 mt-1 rounded-lg border border-light-gray text-black placeholder-light-gray bg-white disabled:bg-gray-200 focus:outline-none focus:ring-transparent focus:border-purple">
                                            @foreach ($uom as $key => $type)
                                                <option value="{{ $key }}"> {{ $type }} </option>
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
                                            @change="isFragile" v-bind:data-index="index" value="0"
                                            @if (!$fulfillment->permissions->can_be_packed) disabled @endif>
                                    </div>
                                </x-table.td>

                                <x-table.td class="hidden w-2/12 sm:table-cell">
                                    <div class="flex justify-center">
                                        <input type="checkbox" class="m-auto" name="items[][is_packed]"
                                            v-bind:disabled="row.is_packed == 1" data-item="is_packed"
                                            v-bind:id="index + '_is_packed'" v-bind:data-index="index"
                                            @change="checkIsPacked" value="0"
                                            @if (!$fulfillment->permissions->can_be_packed) readonly @endif>
                                    </div>
                                </x-table.td>

                                <x-table.td class="hidden w-2/12 sm:table-cell">
                                    <button type="button" class="flex justify-center" @click="showVisibility(index)">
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
                                        data-item="height" v-model="row.height" v-bind:disabled="row.is_packed == 1"
                                        label="{{ trans('warehouse::fulfillments.columns.height') }}"
                                        readonly="{{ $fulfillment->permissions->can_be_packed ? false : true }}" />
                                </x-table.td>
                                <x-table.td class="hidden w-4/12 sm:table-cell">
                                    <x-form.group.number min="0" not-required name="items[][width]"
                                        data-item="width" v-model="row.width" v-bind:disabled="row.is_packed == 1"
                                        label="{{ trans('warehouse::fulfillments.columns.width') }}"
                                        readonly="{{ $fulfillment->permissions->can_be_packed ? false : true }}" />
                                </x-table.td>
                                <x-table.td class="hidden w-4/12 sm:table-cell">
                                    <x-form.group.number min="0" not-required name="items[][length]"
                                        data-item="length" v-model="row.length" v-bind:disabled="row.is_packed == 1"
                                        label="{{ trans('warehouse::fulfillments.columns.length') }}"
                                        readonly="{{ $fulfillment->permissions->can_be_packed ? false : true }}" />
                                </x-table.td>
                                <x-table.td class="hidden w-4/12 sm:table-cell">
                                    <x-form.group.number min="0" not-required name="items[][weight]"
                                        data-item="weight" v-model="row.weight" v-bind:disabled="row.is_packed == 1"
                                        label="{{ trans('warehouse::fulfillments.columns.weight') }}"
                                        readonly="{{ $fulfillment->permissions->can_be_packed ? false : true }}" />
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
                                                v-model="item.packed_quantity"
                                                readonly="{{ $fulfillment->permissions->can_be_packed ? false : true }}" />
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            {{-- Row Items End --}}
                        </x-table.tbody>
                    </x-table>
                </div>
                {{-- Pack Card Ends --}}

                @can('update-warehouse-fulfillment')
                    <x-form.section class="mb-8">
                        @if ($fulfillment->permissions->can_be_packed)
                            <x-slot name="foot">
                                <div v-if="canPacksBeSaved">
                                    <x-form.buttons cancel-route="warehouse.fulfillment.index" />
                                </div>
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

    <x-script folder="warehouse" file="fulfillment-packing" />
</x-layouts.admin>
