<x-layouts.admin>
    <x-slot name="title">
        {{ $item->name }}
    </x-slot>

    <x-slot name="status">
        @if (! $item->enabled)
            <x-index.disable text="{{ trans_choice('general.items', 1) }}" />
        @endif
    </x-slot>

    <x-slot name="favorite"
        title="{{ $item->name }}"
        icon="inventory_2"
        :route="['inventory.items.show', $item->id]"
    ></x-slot>

    <x-slot name="buttons">
        @can('update-inventory-items')

            @if(isset($item->category->has_batches) && $item->category->has_batches == "1") 
                <x-link href="{{ route('inventory.items.create-batch', $item->id) }}">
                    {{ trans('general.new_batch') }}
                 </x-link>          
            @endif
            
            <x-link href="{{ route('inventory.items.edit', $item->id) }}">
                {{ trans('general.edit') }}
            </x-link>

            <x-dropdown id="item-show">
                <x-slot name="trigger">
                    <span class="material-icons">more_horiz</span>
                </x-slot>

                @can('create-common-items')
                    <x-dropdown.link href="{{ route('items.duplicate', $item->id) }}">
                        {{ trans('general.duplicate') }}
                    </x-dropdown.link>
                @endcan

                <x-dropdown.link href="{{ route('inventory.items.export-history', $item->id, request()->input()) }}">
                    {{ trans('general.export') }}
                </x-dropdown.link>

                <x-dropdown.link href="{{ route('inventory.items.print-barcode', $item->id) }}">
                    {{ trans('inventory::general.print_barcode') }}
                </x-dropdown.link>

                @can('delete-inventory-items')
                    <x-delete-link :model="$item" route="inventory.items.destroy" :text="trans_choice('inventory::general.items', 1)" />
                @endcan
            </x-dropdown>
        @endcan
    </x-slot>

    <x-slot name="content">
        <x-show.container>
            <x-show.summary>
                <x-show.summary.left>
                    @stack('item_information_start')
                        @if ($item->picture)
                            <div class="w-full lg:w-5/12 flex items-center">
                                <div class="flex flex-col text-black text-sm font-medium">
                                    <img class="text-sm font-weight-600 max-w" src="{{ Storage::url($item->picture->id) }}" alt="{{ $item->name }}">
                                </div>
                            </div>
                        @else
                            <x-slot name="avatar">
                                {{ $item->initials ?? null }}
                            </x-slot>
                        @endif
                    @stack('item_information_end')
                </x-show.summary.left>

                <x-show.summary.right>
                    <div class="w-1/2 sm:w-1/3 text-center group">
                        <div class="relative text-xl sm:text-6xl text-purple group-hover:text-purple-700 mb-2">
                            {{ $item->inventory()->whereIn('warehouse_id',$userWarehouses)->sum('opening_stock') }}
                            <span class="w-8 absolute left-0 right-0 m-auto -bottom-1 bg-gray-200 transition-all group-hover:bg-gray-900" style="height: 1px;"></span>
                        </div>

                        <span class="font-light mt-3">
                            {{ trans('inventory::general.stock') }}
                        </span>
                    </div>

                    <div class="w-1/2 sm:w-1/3 text-center group">
                        <div class="relative text-xl sm:text-6xl text-purple group-hover:text-purple-700 mb-2">
                            {{ $item->inventory()->sum('reserved_stock') }}
                            <span class="w-8 absolute left-0 right-0 m-auto -bottom-1 bg-gray-200 transition-all group-hover:bg-gray-900" style="height: 1px;"></span>
                        </div>

                        <span class="font-light mt-3">
                            {{ trans('inventory::general.reserved_stock') }}
                        </span>
                    </div>

                    <div class="w-1/2 sm:w-1/3 text-center group">
                        <div class="relative text-xl sm:text-6xl text-purple group-hover:text-purple-700 mb-2">
                            <x-money amount="{{ $total_income }}" currency="{{ setting('default.currency') }}" convert />
                            <span class="w-8 absolute left-0 right-0 m-auto -bottom-1 bg-gray-200 transition-all group-hover:bg-gray-900" style="height: 1px;"></span>
                        </div>

                        <span class="font-light mt-3">
                            {{ trans_choice('general.incomes', 1) }}
                        </span>
                    </div>

                    <div class="w-1/2 sm:w-1/3 text-center group">
                        <div class="relative text-xl sm:text-6xl text-purple group-hover:text-purple-700 mb-2">
                            <x-money amount="{{ $total_expense }}" currency="{{ setting('default.currency') }}" convert />
                            <span class="w-8 absolute left-0 right-0 m-auto -bottom-1 bg-gray-200 transition-all group-hover:bg-gray-900" style="height: 1px;"></span>
                        </div>

                        <span class="font-light mt-3">
                            {{ trans_choice('general.expenses', 1) }}
                        </span>
                    </div>
                </x-show.summary.right>
            </x-show.summary>

            <x-show.content>
                <x-show.content.left>
                    @stack('item_sku_start')
                        <div class="flex flex-col text-sm mb-5">
                            <div class="font-medium">{{ trans('inventory::general.sku') }}</div>
                            <span>{{ $item->inventory()->value('sku') }}</span>
                        </div>
                    @stack('item_sku_end')

                    @stack('item_sale_price_start')
                        @if ($item->sale_price)
                            <div class="flex flex-col text-sm mb-5">
                                <div class="font-medium">{{ trans('items.sale_price') }}</div>
                                <span>
                                    <x-money amount="{{ $item->sale_price }}" currency="{{ setting('default.currency') }}" convert />
                                </span>
                            </div>
                        @endif
                    @stack('item_sale_price_end')

                    @stack('item_purchase_price_start')
                        @if ($item->purchase_price)
                            <div class="flex flex-col text-sm mb-5">
                                <div class="font-medium">{{ trans('items.purchase_price') }}</div>
                                <span>
                                    <x-money amount="{{ $item->purchase_price }}" currency="{{ setting('default.currency') }}" convert />
                                </span>
                            </div>
                        @endif
                    @stack('item_purchase_price_end')

                    @stack('item_opening_stock_value_start')
                        @if ($item->inventory()->sum('opening_stock_value'))
                            <div class="flex flex-col text-sm mb-5">
                                <div class="font-medium">{{ trans('inventory::items.opening_stock') }}</div>
                                <span>{{ $item->inventory()->sum('opening_stock_value') }}</span>
                            </div>
                        @endif
                    @stack('item_opening_stock_value_end')

                    @stack('item_unit_start')
                        @if ($item->inventory()->value('unit'))
                            <div class="flex flex-col text-sm mb-5">
                                <div class="font-medium">{{ trans('inventory::general.unit') }}</div>
                                <span>{{ $item->inventory()->value('unit') }}</span>
                            </div>
                        @endif
                    @stack('item_unit_end')

                    @stack('item_returnable_start')
                        @if ($item->inventory()->value('returnable') == true)
                            <div class="flex flex-col text-sm mb-5">
                                <span class="font-medium">{{ trans('inventory::items.returnable') }}</span>
                            </div>
                        @endif
                    @stack('item_returable_end')

                    @stack('item_category_start')
                        <div class="flex flex-col text-sm mb-5">
                            <div class="font-medium">{{ trans_choice('general.categories', 1) }}</div>
                            <span>{{ $item->category->name }}</span>
                        </div>
                    @stack('item_category_end')

                    @if (in_array((string) setting('pos.exhibition.enable_exhibition_integration', 0), ['true', '1'],true))

                    @stack('item_tariff_code_start')
                        <div class="flex flex-col text-sm mb-5">
                            <div class="font-medium">{{ trans_choice('general.tariff_code', 1) }}</div>
                            <span>{{ $item->tariffCode }}</span>
                        </div>
                    @stack('item_tariff_code_end')


                    @stack('item_tariff_code_description_arabic_start')
                        <div class="flex flex-col text-sm mb-5">
                            <div class="font-medium">{{ trans_choice('general.tariff_code_description_arabic', 1) }}</div>
                            <span>{{ $item->tariffCodeDescriptionArabic }}</span>
                        </div>
                    @stack('item_tariff_code_description_arabic_end')


                    @stack('item_customs_duty_start')
                        <div class="flex flex-col text-sm mb-5">
                            <div class="font-medium">{{ trans_choice('general.customs_duty', 1) }}</div>
                            <span>{{ $item->customsDuty }}</span>
                        </div>
                    @stack('item_customs_duty_end')

                    @endif


                    @stack('tax_input_start')
                        @if ($item->tax)
                            <div class="flex flex-col text-sm mb-5">
                                <div class="font-medium">{{ trans_choice('general.taxes', 1) }}</div>
                                <span>{{ $item->tax->name }}</span>
                            </div>
                        @endif
                    @stack('tax_input_end')

                    @stack('item_barcode_start')
                        @if ($item->inventory()->value('barcode'))
                            <div class="flex flex-col text-sm mb-2">
                                <div class="font-medium">{{ trans('inventory::general.barcode') }}</div>
                            </div>
                            <div class="flex flex-col text-sm mb-5">
                                <div class="font-medium">
                                    <img src="{{ $barcode ? Storage::url($barcode->id) : asset('modules/Inventory/Resources/assets/img/barcode/code_128.png') }}" class="image-style">
                                </div>
                                <span>{{ $item->inventory()->value('barcode') ?? 'brcd123456789' }}</span>
                            </div>
                        @endif
                    @stack('item_barcode_end')
                </x-show.content.left>

                <x-show.content.right>
                        <x-tabs active="overview">
                            <x-slot name="navs">
                                @stack('overview_nav_start')
                                    <x-tabs.nav
                                        id="overview"
                                        name="{{ trans('inventory::general.overview') }}"
                                        active
                                        class="relative px-8 text-sm text-black text-center pb-2 cursor-pointer transition-all border-b swiper-slide"
                                    />
                                @stack('overview_nav_end')

                                @stack('histories_nav_start')
                                    <x-tabs.nav
                                        id="histories"
                                        name="{{ trans_choice('inventory::general.histories', 1) }}"
                                        class="relative px-8 text-sm text-black text-center pb-2 cursor-pointer transition-all border-b swiper-slide"
                                    />
                                @stack('histories_nav_end')

                                @stack('warehouses_stock_nav_start')
                                    <x-tabs.nav
                                        id="warehouses_stock"
                                        name="{{ trans_choice('inventory::general.stock', 1) }}"
                                        class="relative px-8 text-sm text-black text-center pb-2 cursor-pointer transition-all border-b swiper-slide"
                                    />
                                @stack('warehouse_stock_nav_end')

                                @if(count($batches) > 0)
                                     @stack('batches_nav_start')
                                        <x-tabs.nav
                                        id="batches"
                                        name="{{ trans_choice('general.batch', 1) }}"
                                        class="relative px-8 text-sm text-black text-center pb-2 cursor-pointer transition-all border-b swiper-slide"
                                        />
                                    @stack('batches_nav_end')
                                @endif

                            </x-slot>

                            <x-slot name="content">
                                @stack('overview_tab_start')
                                    <x-tabs.tab id="overview">
                                        @widget('Modules\Inventory\Widgets\Items\IncomeLineChart', $item)
                                        <div class="flex">
                                            @widget('Modules\Inventory\Widgets\Items\TotalCurrentStock', $item)
                                            @widget('Modules\Inventory\Widgets\Items\WarehouseReorderLevel', $item)
                                        </div>
                                    </x-tabs.tab>
                                @stack('overview_tab_start')

                                @stack('histories_tab_start')
                                    <x-tabs.tab id="histories">
                                        <x-table>
                                            <x-table.thead>
                                                <x-table.tr class="flex items-center px-1">
                                                    <x-table.th class="w-4/12 sm:w-4/12">
                                                        <x-slot name="first">
                                                            <x-sortablelink
                                                                column="date"
                                                                title="{{ trans('general.date') }}"
                                                                :query="['filter' => 'active, visible']"
                                                                :arguments="['class' => 'col-aka', 'rel' => 'nofollow']"
                                                            />
                                                        </x-slot>
                                                        <x-slot name="second">
                                                            <x-sortablelink column="number" title="{{ trans_choice('general.numbers', 1) }}" />
                                                        </x-slot>
                                                    </x-table.th>

                                                    <x-table.th class="w-3/12 hidden sm:table-cell">
                                                        {{ trans('inventory::general.action') . ' ' . trans_choice('general.types', 1) }}
                                                    </x-table.th>

                                                    <x-table.th class="w-3/12 hidden sm:table-cell">
                                                        {{ trans_choice('inventory::general.warehouses', 1) }}
                                                    </x-table.th>

                                                    <x-table.th class="w-2/12 hidden sm:table-cell">
                                                        {{ trans('invoices.quantity') }}
                                                    </x-table.th>
                                                </x-table.tr>
                                            </x-table.thead>

                                            <x-table.tbody>
                                                @foreach($item_histories as $item)
                                                    <x-table.tr data-table-list class="relative flex items-center border-b hover:bg-gray-100 px-1 group">
                                                        <x-table.td class="w-4/12 sm:w-4/12">
                                                            <x-slot name="first" class="font-bold truncate" override="class">
                                                                <x-date date="{{ $item->created_at }}" />
                                                            </x-slot>
                                                            <x-slot name="second">
                                                                <a href="{{ url($item->action_url) }}" class="border-black border-b border-dashed">{{ $item->number ? '' . $item->number . '' : '---' }}</a>
                                                            </x-slot>
                                                        </x-table.td>

                                                        <x-table.td class="w-3/12 hidden sm:table-cell">
                                                            {{ $item->action_type }}
                                                        </x-table.td>

                                                        <x-table.td class="w-3/12 hidden sm:table-cell">
                                                            <a href="{{ route('inventory.warehouses.show', [$item->warehouse_id]) }}" class="border-black border-b border-dashed">{{ $item->warehouse->name }}</a>
                                                        </x-table.td>

                                                        <x-table.td class="w-2/12 hidden sm:table-cell">
                                                            {{ $item->operation_type . $item->quantity }}
                                                        </x-table.td>
                                                    </x-table.tr>
                                                @endforeach
                                            </x-table.tbody>
                                        </x-table>

                                        <x-pagination :items="$item_histories" type="item_histories"/>
                                    </x-tabs.tab>
                                @stack('histories_tab_end')

                                @stack('warehouses_stock_tab_start')
                                    <x-tabs.tab id="warehouses_stock">
                                        <x-table>
                                            <x-table.thead>
                                                <x-table.tr class="flex items-center px-1">
                                                    <x-table.th class="w-4/12 sm:w-4/12">
                                                        {{ trans_choice('inventory::general.warehouses', 1) }}

                                                    </x-table.th>

                                                    <x-table.th class="w-3/12 hidden sm:table-cell">
                                                        {{ trans('inventory::items.opening_stock')  }}
                                                    </x-table.th>

                                                    <x-table.th class="w-3/12 hidden sm:table-cell">
                                                        {{ trans_choice('inventory::general.stock', 1) }}
                                                    </x-table.th>

                                                    <x-table.th class="w-3/12 hidden sm:table-cell">
                                                        {{ trans_choice('inventory::items.reorder_level', 1) }}
                                                    </x-table.th>

                                                </x-table.tr>
                                            </x-table.thead>

                                            <x-table.tbody>
                                                @foreach($warehousesStock as $stock)
                                                    <x-table.tr data-table-list class="relative flex items-center border-b hover:bg-gray-100 px-1 group">
                                                        <x-table.td class="w-4/12 sm:w-4/12">
                                                            {{ $stock?->warehouse?->name }}
                                                        </x-table.td>

                                                        <x-table.td class="w-3/12 hidden sm:table-cell">
                                                            {{ $stock->opening_stock_value }}
                                                        </x-table.td>

                                                        <x-table.td class="w-3/12 hidden sm:table-cell">
                                                            {{ $stock->opening_stock }}
                                                        </x-table.td>

                                                        <x-table.td class="w-3/12 hidden sm:table-cell">
                                                            {{ $stock->reorder_level }}
                                                        </x-table.td>

                                                    </x-table.tr>
                                                @endforeach
                                            </x-table.tbody>
                                        </x-table>

                                        <x-pagination :items="$warehousesStock" type="warehousesStock"/>
                                    </x-tabs.tab>
                                @stack('warehouses_stock_tab_end')

                                @stack('batches_tab_start')
                                    <x-tabs.tab id="batches">
                                        <x-table>
                                            <x-table.thead>
                                                <x-table.tr class="flex items-center px-1">
                                                    <x-table.th class="w-4/12 sm:w-4/12">
                                                        {{ trans('general.batch_number') }}

                                                    </x-table.th>

                                                    <x-table.th class="w-3/12 hidden sm:table-cell">
                                                        {{ trans('inventory::items.opening_stock')  }}
                                                    </x-table.th>

                                                    <x-table.th class="w-3/12 hidden sm:table-cell">
                                                        {{ trans_choice('inventory::general.stock', 1) }}
                                                    </x-table.th>

                                                    <x-table.th class="w-3/12 hidden sm:table-cell">
                                                        {{ trans_choice('items.sale_price', 1) }}
                                                    </x-table.th>

                                                    <x-table.th class="w-3/12 hidden sm:table-cell">
                                                        {{ trans_choice('items.purchase_price', 1) }}
                                                    </x-table.th>

                                                </x-table.tr>
                                            </x-table.thead>

                                            <x-table.tbody>
                                                @foreach($batches as $batch)
                                                    @php
                                                        $more_actions = [
                                                            [
                                                                'title' => trans('inventory::general.print_barcode'),
                                                                'icon' => 'print',
                                                                'url' => route('inventory.batches.print-barcode', $batch->batch->id),
                                                                'permission' => 'update-inventory-items',
                                                            ],
                                                            [
                                                                'title' => trans('general.edit'),
                                                                'icon' => 'edit',
                                                                'url' => route('inventory.items.edit-batch',['itemId' => $batch->item_id, 'batchId' => $batch->batch_id]),
                                                                'permission' => 'update-inventory-items',
                                                          ],

                                                        ];
                                                    @endphp

                                                    <x-table.tr data-table-list class="relative flex items-center border-b hover:bg-gray-100 px-1 group">
                                                        <x-table.td class="w-4/12 sm:w-4/12">
                                                            {{ $batch->batch->number }}
                                                        </x-table.td>

                                                        <x-table.td class="w-3/12 hidden sm:table-cell">
                                                            {{ $batch->batch->total_opening_stock_value }}
                                                        </x-table.td>

                                                        <x-table.td class="w-3/12 hidden sm:table-cell">
                                                            {{ $batch->batch->total_opening_stock }}
                                                        </x-table.td>

                                                        <x-table.td class="w-3/12 hidden sm:table-cell">
                                                            {{ $batch->batch->sale_price }}
                                                        </x-table.td>

                                                        <x-table.td class="w-3/12 hidden sm:table-cell">
                                                            {{ $batch->batch->purchase_price }}
                                                        </x-table.td>

                                                        <x-table.td kind="action">
                                                            <x-table.actions :actions="$more_actions" />
                                                        </x-table.td>
                                                    </x-table.tr>
                                                @endforeach
                                            </x-table.tbody>
                                        </x-table>

                                        <x-pagination :items="$warehousesStock" type="warehousesStock"/>
                                    </x-tabs.tab>
                                @stack('batches_tab_end')
                            </x-slot>
                        </x-tabs>
                </x-show.content.right>
            </x-show.content>
        </x-show.container>
    </x-slot>

    <x-script alias="inventory" file="items" />
</x-layouts.admin>
