<x-layouts.admin>
    <x-slot name="title">{{ trans_choice('inventory::general.item_groups', 2) }}</x-slot>

    <x-slot name="favorite"
        title="{{ trans_choice('inventory::general.item_groups', 2) }}"
        icon="ballot"
        route="inventory.item-groups.index"
    ></x-slot>

    <x-slot name="buttons">
        @can('create-inventory-item-groups')
            <x-link href="{{ route('inventory.item-groups.create') }}" kind="custom" class="{{ theme_btn_primary() }}">
                {{ trans('general.title.new', ['type' => trans_choice('inventory::general.item_groups', 1)]) }}
            </x-link>
        @endcan
    </x-slot>

    <x-slot name="moreButtons">
        <x-dropdown id="dropdown-more-actions">
            <x-slot name="trigger">
                <span class="material-icons">more_horiz</span>
            </x-slot>

            @can('create-inventory-item-groups')
                <x-dropdown.link href="{{ route('import.create', ['inventory', 'item-groups']) }}">
                    {{ trans('import.import') }}
                </x-dropdown.link>
            @endcan

            <x-dropdown.link href="{{ route('inventory.item-groups.export', request()->input()) }}">
                {{ trans('general.export') }}
            </x-dropdown.link>
        </x-dropdown>
    </x-slot>

    <x-slot name="content">
        @if ($item_groups->count() || request()->get('search', false))
            <x-index.container>
                <x-index.search
                    search-string="Modules\Inventory\Models\ItemGroup"
                    bulk-action="Modules\Inventory\BulkActions\ItemGroups"
                />

                <x-table>
                    <x-table.thead>
                        <x-table.tr class="flex items-center px-1">
                            <x-table.th class="ltr:pr-6 rtl:pl-6 hidden sm:table-cell" override="class">
                                <x-index.bulkaction.all />
                            </x-table.th>

                            <x-table.th class="w-7/12 hidden sm:table-cell">
                                <x-sortablelink column="name" title="{{ trans('general.name') }}" />
                            </x-table.th>

                            <x-table.th class="w-3/12 hidden sm:table-cell">
                                <x-sortablelink column="category.name" title="{{ trans_choice('general.categories', 1) }}" />
                            </x-table.th>

                             <x-table.th class="w-2/12 hidden sm:table-cell">
                                {{ trans_choice('general.items', 2) }}
                            </x-table.th>
                        </x-table.tr>
                    </x-table.thead>

                    <x-table.tbody>
                        @foreach($item_groups as $item)
                            <x-table.tr href="{{ route('inventory.item-groups.edit', $item->id) }}" data-table-list class="relative flex items-center border-b hover:bg-gray-100 px-1 group">
                                <x-table.td class="ltr:pr-6 rtl:pl-6 hidden sm:table-cell" override="class">
                                    <x-index.bulkaction.single id="{{ $item->id }}" name="{{ $item->name }}" />
                                </x-table.td>

                                <x-table.td class="w-7/12 hidden truncate sm:table-cell">
                                    {{ $item->name }}
                                </x-table.td>

                                <x-table.td class="w-3/12 truncate hidden sm:table-cell">
                                    <div class="flex items-center">
                                        <x-index.category :model="$item->category" />
                                    </div>
                                </x-table.td>

                                <x-table.td class="w-2/12 hidden sm:table-cell">
                                    {{ $item->items->count() }}
                                </x-table.td>

                                <x-table.td class="p-0" override="class">
                                    <x-table.actions :model="$item" />
                                </x-table.td>
                            </x-table.tr>
                        @endforeach
                    </x-table.tbody>
                </x-table>

                <x-pagination :items="$item_groups" />
            </x-index.container>
        @else
            <x-empty-page group="inventory" page="item-groups" docs-category="inventory" />
        @endif
    </x-slot>

    <x-script folder="inventory" file="item_groups" />
</x-layouts.admin>
