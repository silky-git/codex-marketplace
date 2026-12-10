<div class="mb-14 border-b-2 border-gray-200 pb-4">
    <div class="border-b-2 border-gray-200  pb-4">
        <h2 class="lg:text-lg font-medium text-black">
            {{ trans('warehouse::fulfillments.columns.pack_units') }}
        </h2> <span class="text-sm font-light text-black">
            {{ trans('warehouse::fulfillments.accordion_descriptions.pack_units') }}
        </span>
    </div>
    <div class="mt-3">
        @if (count($fulfillment->pack_units) > 0)
            @foreach ($fulfillment->pack_units as $pack_unit)
                <div class="p-3 border rounded-lg shadow-sm relative mb-2">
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
                                    <span class="">{{ $pack_unit->name }}</span>
                                </x-table.td>

                                <x-table.td class="hidden w-3/12 sm:table-cell">
                                    <span
                                        class="px-2.5 py-1 text-xs font-medium rounded-xl capitalize bg-status-draft text-text-status-draft">
                                        {{ $pack_unit->uom }}
                                    </span>
                                </x-table.td>
                                <x-table.td class="hidden w-3/12 sm:table-cell">
                                    @if ($pack_unit->is_fragile)
                                        <span
                                            class="px-2.5 py-1 text-xs font-medium rounded-xl capitalize bg-green text-text-status-draft">
                                            {{ trans('general.yes') }}
                                        </span>
                                    @else
                                        <span
                                            class="px-2.5 py-1 text-xs font-medium rounded-xl capitalize bg-status-draft text-text-status-draft">
                                            {{ trans('general.no') }}
                                        </span>
                                    @endif
                                </x-table.td>
                                <x-table.td class="hidden w-3/12 sm:table-cell">
                                    <span class="">{{ $pack_unit->quantity }}</span>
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
                                    <span class="">{{ $pack_unit->height }}</span>
                                </x-table.td>
                                <x-table.td class="hidden w-4/12 sm:table-cell">
                                    <span class="">{{ $pack_unit->width }}</span>
                                </x-table.td>
                                <x-table.td class="hidden w-4/12 sm:table-cell">
                                    <span class="">{{ $pack_unit->length }}</span>
                                </x-table.td>
                                <x-table.td class="hidden w-4/12 sm:table-cell">
                                    <span class="">{{ $pack_unit->weight }}</span>
                                </x-table.td>
                            </x-table.tr>
                            {{-- Dimensions End --}}
                        </x-table.tbody>
                    </x-table>
                </div>
            @endforeach
        @else
            <div class="flex p-4 text-sm text-blue-700 bg-blue-100 rounded-lg dark:bg-blue-200 dark:text-blue-800 mb-8"
                role="alert">
                <svg aria-hidden="true" class="flex-shrink-0 inline w-5 h-5 mr-3" fill="currentColor"
                    viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd"
                        d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                        clip-rule="evenodd"></path>
                </svg>
                <span class="sr-only">Info</span>
                <div>
                    {{ trans('warehouse::fulfillments.alerts.empty_pack_units') }}
                </div>
            </div>
        @endif

        <div class="flex gap-2 justify-end">
            @if (in_array($fulfillment->status, [
                \Modules\Warehouse\Enums\DocumentFulfillmentsStatus::READY_SHIPPING->value,
                \Modules\Warehouse\Enums\DocumentFulfillmentsStatus::SHIPPING->value,
                \Modules\Warehouse\Enums\DocumentFulfillmentsStatus::FULFILLED->value,
                \Modules\Warehouse\Enums\DocumentFulfillmentsStatus::CANCELED->value,
            ]))
                @can('read-warehouse-fulfillment')
                    <x-link kind="primary"
                        href="{{ route('warehouse.fulfillment.showShipping', [
                            'company_id' => company_id(),
                            'fulfillment' => $fulfillment->id,
                        ]) }}">
                        {{ trans('warehouse::fulfillments.actions_labels.view') }}
                    </x-link>
                    <x-link kind="light"
                        href="{{ route('warehouse.fulfillment.printPackingSlip', [
                            'company_id' => company_id(),
                            'fulfillment' => $fulfillment->id,
                        ]) }}">
                        {{ trans('warehouse::fulfillments.actions_labels.print_packing_slips') }}
                    </x-link>
                @endcan
            @endif
        </div>
    </div>
</div>
