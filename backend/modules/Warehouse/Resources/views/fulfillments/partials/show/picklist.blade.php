<div class="mb-14 border-b-2 border-gray-200 pb-4">
    <div class="border-b-2 border-gray-200  pb-4">
        <h2 class="lg:text-lg font-medium text-black">
            {{ trans('warehouse::fulfillments.columns.picklist') }}
        </h2> <span class="text-sm font-light text-black">
            {{ trans('warehouse::fulfillments.accordion_descriptions.picklist') }}
        </span>
    </div>
    <div class="">
        @if (count($fulfillment->items) > 0)
            <x-table>
                <x-table.thead>
                    <x-table.tr class="flex items-center px-1">
                        <x-table.th class="hidden w-4/12 sm:table-cell">
                            {{ trans('warehouse::fulfillments.columns.item_name') }}
                        </x-table.th>

                        <x-table.th class="hidden w-3/12 text-center sm:table-cell">
                            {{ trans('warehouse::fulfillments.columns.warehouse') }}
                        </x-table.th>

                        <x-table.th class="hidden w-2/12 text-center sm:table-cell">
                            {{ trans('warehouse::fulfillments.columns.status') }}
                        </x-table.th>

                        <x-table.th class="hidden w-2/12 text-center sm:table-cell">
                            {{ trans('warehouse::fulfillments.columns.qty') }}
                        </x-table.th>

                        <x-table.th class="hidden w-2/12 text-center sm:table-cell">
                            {{ trans('warehouse::fulfillments.columns.picked_qty') }}
                        </x-table.th>
                    </x-table.tr>
                </x-table.thead>

                <x-table.tbody>
                    @foreach ($fulfillment->items as $item)
                        <x-table.tr class="relative flex items-center px-1 border-b hover:bg-gray-100 group">

                            <x-table.td class="hidden w-4/12 sm:table-cell">
                                <span> {{ $item->name }}</span>
                            </x-table.td>

                            <x-table.td class="hidden w-3/12 sm:table-cell">
                                <span> {{ $item->location_name }}</span>
                            </x-table.td>

                            <x-table.td class="hidden w-2/12 sm:table-cell">
                                <div class="inline-flex justify-center">
                                    @include('warehouse::fulfillments.partials.show.picklist-status')
                                </div>
                            </x-table.td>

                            <x-table.td class="hidden w-2/12 sm:table-cell">
                                <span> {{ $item->quantity }}</span>
                            </x-table.td>

                            <x-table.td class="hidden w-2/12 sm:table-cell">
                                <span> {{ $item->picked_quantity }}</span>
                            </x-table.td>
                        </x-table.tr>
                    @endforeach
                </x-table.tbody>
            </x-table>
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
                    {{ trans('warehouse::fulfillments.alerts.empty_picklist') }}
                </div>
            </div>
        @endif
        <div class="flex gap-2 justify-end">
            @if ($fulfillment->status == \Modules\Warehouse\Enums\DocumentFulfillmentsStatus::PENDING->value &&
                is_null($fulfillment->assigned_user_id))
                @canany(['create-warehouse-fulfillment', 'update-warehouse-fulfillment'])
                    <x-link kind="primary"
                        href="{{ route('warehouse.fulfillment.showPending', [
                            'company_id' => company_id(),
                            'fulfillment' => $fulfillment->id,
                        ]) }}">
                        {{ trans('warehouse::fulfillments.components.asgn_user') }}
                    </x-link>
                @endcanany
            @else
                @can('read-warehouse-fulfillment')
                    <x-link kind="primary"
                        href="{{ route('warehouse.fulfillment.showPicking', [
                            'company_id' => company_id(),
                            'fulfillment' => $fulfillment->id,
                        ]) }}">
                        {{ trans('warehouse::fulfillments.actions_labels.view') }}
                    </x-link>
                    <x-link kind="light"
                        href="{{ route('warehouse.fulfillment.printPicklist', [
                            'company_id' => company_id(),
                            'fulfillment' => $fulfillment->id,
                        ]) }}">
                        {{ trans('warehouse::fulfillments.actions_labels.print_picking_slips') }}
                    </x-link>
                @endcan
            @endif
        </div>
    </div>
</div>
