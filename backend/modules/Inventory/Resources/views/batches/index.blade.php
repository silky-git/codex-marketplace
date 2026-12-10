<x-layouts.admin>
    <x-slot name="title">{{ trans_choice('general.batches', 1) }}</x-slot>

    <x-slot name="favorite" title="{{ trans_choice('general.batches', 2) }}" icon="inventory_2"
        route="inventory.batches.index"></x-slot>


    @push('styles')
        <style>
            /* Define the styles for the small-sized popup */
            .small-popup {
                width: 300px;
                /* Adjust the width as needed */
                height: auto;
                /* You can set a fixed height if necessary */
                font-size: 16px;
                /* Adjust the font size as needed */
            }
        </style>
    @endpush
    <x-slot name="buttons">


        @can('create-common-items')
            <x-link href="{{ route('inventory.batches.create') }}" kind="custom" class="{{ theme_btn_primary() }}">
                {{ trans('general.title.new', ['type' => trans_choice('general.batches', 1)]) }}
            </x-link>
        @endcan
    </x-slot>

    <x-slot name="content">
        @if ($batches->count() || request()->get('search', false))
            <x-index.container>
                <x-index.search search-string="App\Models\Inventory\InventoryItemBatch"
                    bulk-action="Modules\Inventory\BulkActions\Items" />

                <x-table>
                    <x-table.thead>
                        <x-table.tr class="flex batches-center px-1">
                            <x-table.th class="ltr:pr-6 rtl:pl-6 hidden sm:table-cell" override="class">
                                <x-index.bulkaction.all />
                            </x-table.th>

                            <x-table.th class="w-4/12 sm:w-4/12">
                                <x-slot name="first">
                                    <x-sortablelink column="name" title="{{ trans('general.batch_number') }}" />
                                </x-slot>
                            </x-table.th>

                            <x-table.th class="w-4/12 sm:w-4/12">
                                <x-sortablelink column="item"
                                    title="{{ trans_choice('inventory::general.items', 1) }}" />
                            </x-table.th>

                            <x-table.th class="w-3/12 hidden sm:table-cell">
                                {{ trans('inventory::general.barcode') }}
                            </x-table.th>

                            <x-table.th class="w-2/12 hidden sm:table-cell">
                                {{ trans('inventory::general.stock') }}
                            </x-table.th>

                            <x-table.th
                                class="w-5/12 sm:w-3/12 ltr:pl-6 rtl:pr-6 py-3 ltr:text-right rtl:text-left text-xs font-medium text-black tracking-wider"
                                override="class">
                                <x-slot name="first">
                                    <x-sortablelink column="sale_price" title="{{ trans('items.sale_price') }}" />
                                </x-slot>
                                <x-slot name="second">
                                    <x-sortablelink column="purchase_price"
                                        title="{{ trans('items.purchase_price') }}" />
                                </x-slot>
                            </x-table.th>
                        </x-table.tr>
                    </x-table.thead>
                    <x-table.tbody>
                        @foreach ($batches as $batch)
                            @php
                                $action = route('inventory.batches.edit', $batch->id);

                                $more_actions = [
                                    [
                                        'title' => trans('general.edit'),
                                        'icon' => 'edit',
                                        'url' => route('inventory.batches.edit', $batch->id),
                                        'permission' => 'update-inventory-items',
                                    ],
                                    [
                                        'title' => trans('inventory::general.print_barcode'),
                                        'icon' => 'print',
                                        'url' => route('inventory.batches.print-barcode', $batch->id),
                                        'permission' => 'update-inventory-items',
                                    ],
                                ];
                            @endphp

                            <x-table.tr href="{{ $action }}" data-table-list
                                class="relative flex batches-center border-b hover:bg-gray-100 px-1 group">
                                <x-table.td class="ltr:pr-6 rtl:pl-6 hidden sm:table-cell" override="class">
                                    <x-index.bulkaction.single id="{{ $batch->id }}" name="{{ $batch->number }}" />
                                </x-table.td>

                                <x-table.td class="w-4/12 sm:w-4/12 truncate">
                                    <x-slot name="first" class="flex batches-center font-bold" override="class">
                                        <div class="truncate">
                                            {{ $batch->number }}
                                        </div>
                                    </x-slot>
                                </x-table.td>

                                <x-table.td class="w-4/12 sm:w-4/12 truncate">
                                    {{ $batch->inventoryItems[0]->item->name ?? trans('general.na') }}
                                </x-table.td>

                                <x-table.td class="w-3/12 truncate hidden sm:table-cell">
                                    <div class="flex batches-center">
                                        {{ $batch->inventoryItems[0]->barcode ?? trans('general.na') }}
                                    </div>
                                </x-table.td>

                                <x-table.td class="w-2/12 hidden sm:table-cell">
                                    {{ $batch->total_opening_stock ?? trans('general.na') }}
                                </x-table.td>


                                <x-table.td
                                    class="relative w-5/12 sm:w-3/12 ltr:pl-6 rtl:pr-6 py-4 ltr:text-right rtl:text-left whitespace-nowrap text-sm font-normal text-black"
                                    override="class">
                                    <x-slot name="first">
                                        @if ($batch->sale_price)
                                            <x-money amount="{{ $batch->sale_price }}"
                                                currency="{{ setting('default.currency') }}" convert />
                                        @else
                                            <x-empty-data />
                                        @endif
                                    </x-slot>
                                    <x-slot name="second">
                                        @if ($batch->purchase_price)
                                            <x-money amount="{{ $batch->purchase_price }}"
                                                currency="{{ setting('default.currency') }}" convert />
                                        @else
                                            <x-empty-data />
                                        @endif
                                    </x-slot>
                                </x-table.td>

                                <x-table.td class="p-0" override="class">
                                    <x-table.actions :actions="$more_actions" />
                                </x-table.td>
                            </x-table.tr>
                        @endforeach
                    </x-table.tbody>
                </x-table>

                <x-pagination :items="$batches" />
            </x-index.container>
        @else
            <x-empty-page group="inventory" page="batches" docs-category="inventory" />
        @endif
    </x-slot>

    {{-- <x-script alias="inventory" file="batches" /> --}}
    <x-script file="inventory/batches" />


    @push('scripts')
        <script type="text/javascript">
            window.are_confirm = "{{ trans('general.confirm_declaration') }}";
            window.are_confirm_2nd_msg = "{{ trans('general.are_you_sure_you_want_to_confirm_declaration') }}";
            window.cancel = "{{ trans('general.cancel') }}";
            window.yes_sure = "{{ trans('general.yes_sure') }}";
            window.sending_request = "{{ trans('general.sending_request') }}";
            window.please_wait = "{{ trans('general.please_wait') }}";
            window.declaration_sent_successfully = "{{ trans('general.declaration_confirmed') }}";
            window.ops_something_went_wrong = "{{ trans('general.ops_something_went_wrong') }}";
            window.error = "{{ trans('general.error') }}";
            window.success = "{{ trans('general.success') }}";
        </script>
    @endpush


</x-layouts.admin>
