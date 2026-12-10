<x-layouts.admin>
    <x-slot name="title">{{ trans_choice('general.items', 2) }}</x-slot>

    <x-slot name="favorite" title="{{ trans_choice('general.items', 2) }}" icon="inventory_2" route="inventory.items.index"></x-slot>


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

        @can('read-pos-exhibition-settings')
        @if(!in_array(setting("pos.exhibition.declared_items"), ['true', '1'], true))
            <button v-on:click="OnClickExhibitionItemDeclaration()" class="px-3 py-1.5 mb-3 sm:mb-0 rounded-md text-sm font-medium leading-6 bg-schemePrimary-blue hover:bg-schemeTertiary-blue text-white ">
                {{ trans('general.Exhibition Item Declaration') }}
            </button>
        @endif
        @endcan

        @can('create-common-items')
        <x-link href="{{ route('inventory.items.create') }}" kind="custom" class="{{ theme_btn_primary() }}">
            {{ trans('general.title.new', ['type' => trans_choice('general.items', 1)]) }}
        </x-link>
        @endcan
    </x-slot>

    <x-slot name="moreButtons">
        <x-dropdown id="dropdown-more-actions">
            <x-slot name="trigger">
                <span class="material-icons">more_horiz</span>
            </x-slot>

            @can('create-common-items')
            <x-dropdown.link href="{{ route('import.create', ['inventory', 'items']) }}">
                {{ trans('import.import') }}
            </x-dropdown.link>
            @endcan

            <x-dropdown.link href="{{ route('inventory.items.export', request()->input()) }}">
                {{ trans('general.export') }}
            </x-dropdown.link>
        </x-dropdown>
    </x-slot>

    <x-slot name="content">
        @if ($items->count() || request()->get('search', false))
        <x-index.container>
            <x-index.search search-string="App\Models\Common\Item" bulk-action="Modules\Inventory\BulkActions\Items" />

            <x-table>
                <x-table.thead>
                    <x-table.tr class="flex items-center px-1">
                        <x-table.th class="ltr:pr-6 rtl:pl-6 hidden sm:table-cell" override="class">
                            <x-index.bulkaction.all />
                        </x-table.th>

                        <x-table.th class="w-4/12 sm:w-4/12">
                            <x-slot name="first">
                                <x-sortablelink column="name" title="{{ trans('general.name_and_group') }}" />
                            </x-slot>
                            <x-slot name="second">
                                <x-sortablelink column="description" title="{{ trans('general.description') }}" />
                            </x-slot>
                        </x-table.th>

                        <x-table.th class="w-3/12 hidden sm:table-cell">
                            <x-sortablelink column="category.name" title="{{ trans_choice('general.categories', 1) }}" />
                        </x-table.th>

                        <x-table.th class="w-3/12 hidden sm:table-cell">
                            {{ trans('inventory::general.sku') }}
                        </x-table.th>

                        <x-table.th class="w-2/12 hidden sm:table-cell">
                            {{ trans('inventory::general.stock') }}
                        </x-table.th>

                        <x-table.th class="w-2/12 hidden sm:table-cell">
                            {{ trans('inventory::general.reserved_stock') }}
                        </x-table.th>

                        <x-table.th class="w-5/12 sm:w-3/12 ltr:pl-6 rtl:pr-6 py-3 ltr:text-right rtl:text-left text-xs font-medium text-black tracking-wider" override="class">
                            <x-slot name="first">
                                <x-sortablelink column="sale_price" title="{{ trans('items.sale_price') }}" />
                            </x-slot>
                            <x-slot name="second">
                                <x-sortablelink column="purchase_price" title="{{ trans('items.purchase_price') }}" />
                            </x-slot>
                        </x-table.th>
                    </x-table.tr>
                </x-table.thead>
                <x-table.tbody>
                    @foreach($items as $item)
                    @php
                    $action = route('inventory.items.edit', $item->id);

                    $more_actions = [
                    [
                    'title' => trans('general.edit'),
                    'icon' => 'edit',
                    'url' => route('inventory.items.edit', $item->id),
                    'permission' => 'update-inventory-items',
                    ],
                    [
                    'title' => trans('general.duplicate'),
                    'icon' => 'file_copy',
                    'url' => route('items.duplicate', $item->id),
                    'permission' => 'create-common-items',
                    ],
                    [
                    'type' => 'delete',
                    'title' => trans('general.delete'),
                    'icon' => 'delete',
                    'route' => 'inventory.items.destroy',
                    'permission' => 'delete-inventory-items',
                    'model' => $item,
                    ]
                    ];

                    if(user()->can('create-salla-settings')){
                    $more_actions [] = [
                    'title' => trans('general.duplicate_to_salla'),
                    'icon' => 'exit_to_app',
                    'url' => route('inventory.items.duplicate.to.salla', $item->id),
                    'permission' => 'create-salla-settings',
                    ];
                    }
                    if($item->created_from == 'salla::ui'){
                    unset($more_actions[2]);
                    unset($more_actions[3]);
                    }

                    if ($item->inventory()->first()) {
                    $action = route('inventory.items.show', $item->id);
                    $more_actions = $item->inventory()->first()->line_actions;
                    }

                    if(isset($item->category->has_batches) && $item->category->has_batches == "1"){
                    $more_actions [] = [
                    'title' => trans('general.new_batch'),
                    'icon' => 'exit_to_app',
                    'url' => route('inventory.items.create-batch', $item->id),
                    'permission' => 'create-common-items',
                    'model' => $item,
                    ];
                    }
                    @endphp

                    <x-table.tr href="{{ $action }}" data-table-list class="relative flex items-center border-b hover:bg-gray-100 px-1 group">
                        <x-table.td class="ltr:pr-6 rtl:pl-6 hidden sm:table-cell" override="class">
                            <x-index.bulkaction.single id="{{ $item->id }}" name="{{ $item->name }}" />
                        </x-table.td>

                        <x-table.td class="w-4/12 sm:w-4/12 truncate">
                            <x-slot name="first" class="flex items-center font-bold" override="class">
                                <div class="truncate">
                                    {{ isset($item->itemGroupItem) ? optional(optional($item->itemGroupItem)->group)->name : $item->name }}
                                </div>

                                @if (! $item->enabled)
                                <x-index.disable text="{{ trans_choice('general.items', 1) }}" />
                                @endif
                            </x-slot>
                            <x-slot name="second" class="font-normal w-32 truncate" override="class">
                                {{ $item->description }}
                            </x-slot>
                        </x-table.td>

                        <x-table.td class="w-3/12 truncate hidden sm:table-cell">
                            <div class="flex items-center">
                                <x-index.category :model="$item->category" />
                            </div>
                        </x-table.td>

                        <x-table.td class="w-3/12 truncate hidden sm:table-cell">
                            <div class="flex items-center">
                                {{ $item->inventory_item_sku ?? trans('general.na') }}
                            </div>
                        </x-table.td>

                        <x-table.td class="w-2/12 hidden sm:table-cell">
                            @if ($item->inventory()->first())
                            @include('inventory::items.partials.table-item-stock')
                            @else
                            {{ trans('general.na') }}
                            @endif

                            @if ($item->inventory()->avg('reorder_level') > $item->inventory()->sum('opening_stock'))
                            <x-tooltip id="tooltip-{{ $item->id }}" placement="top" message="{{ trans('inventory::items.low_stock') }}" backgroundColor="bg-purple" textColor="text-white" borderColor="before:bg-purple">
                                <span class="material-icons-round text-red text-xs ml-2">
                                    warning
                                </span>
                            </x-tooltip>
                            @endif
                        </x-table.td>

                        <x-table.td class="w-2/12 hidden sm:table-cell">
                            <div class="flex items-center">
                                {{ $item->inventory()->sum('reserved_stock') ?? trans('general.na') }}
                            </div>
                        </x-table.td>

                        <x-table.td class="relative w-5/12 sm:w-3/12 ltr:pl-6 rtl:pr-6 py-4 ltr:text-right rtl:text-left whitespace-nowrap text-sm font-normal text-black" override="class">
                            <x-slot name="first">
                                @if ($item->sale_price)
                                <x-money amount="{{ $item->sale_price }}" currency="{{ setting('default.currency') }}" convert />
                                @else
                                <x-empty-data />
                                @endif
                            </x-slot>
                            <x-slot name="second">
                                @if ($item->purchase_price)
                                <x-money amount="{{ $item->purchase_price }}" currency="{{ setting('default.currency') }}" convert />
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

            <x-pagination :items="$items" />
        </x-index.container>
        @else
        <x-empty-page group="inventory" page="items" docs-category="inventory" />
        @endif
    </x-slot>

    {{-- <x-script alias="inventory" file="items" /> --}}
    <x-script file="inventory/items" />


    @push('scripts')

    <script type="text/javascript">
        window.are_confirm = "{{ trans('general.confirm_declaration') }}";
        window.are_confirm_2nd_msg = "{{ trans('general.are_you_sure_you_want_to_confirm_declaration') }}";
        window.cancel = "{{ trans('general.cancel') }}";
        window.yes_sure = "{{ trans('general.yes_sure') }}";
        window.sending_request = "{{trans('general.sending_request')}}";
        window.please_wait = "{{trans('general.please_wait')}}";
        window.declaration_sent_successfully = "{{trans('general.declaration_confirmed')}}";
        window.ops_something_went_wrong = "{{trans('general.ops_something_went_wrong')}}";
        window.error = "{{trans('general.error')}}";
        window.success = "{{trans('general.success')}}";
    </script>

    @endpush


</x-layouts.admin>
