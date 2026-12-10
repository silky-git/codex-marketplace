<x-layouts.admin>
    <x-slot name="title">{{ trans_choice('inventory::general.modifiers', 2) }}</x-slot>

    <x-slot name="favorite"
        title="{{ trans_choice('inventory::general.modifiers', 2) }}"
        icon="tune"
        route="inventory.modifiers.index"
    ></x-slot>

    <x-slot name="buttons">

        @can("create-inventory-modifiers")
            <x-link href="{{ route('inventory.modifiers.create') }}" kind="custom" class="{{ theme_btn_primary() }}">
                {{ trans('general.title.new', ['type' => trans_choice('inventory::general.modifiers', 1)]) }}
            </x-link>
        @endcan
    </x-slot>

    <x-slot name="content">
        @if ($modifiers->count() || request()->get('search', false))
            <x-index.container>
                <x-index.search
                    search-string="Modules\Inventory\Models\modifier"
                    bulk-action="Modules\Inventory\BulkActions\modifiers"
                />

                <x-table>
                    <x-table.thead>
                        <x-table.tr class="flex items-center px-1">
                            <x-table.th class="ltr:pr-6 rtl:pl-6 hidden sm:table-cell" override="class">
                                <x-index.bulkaction.all />
                            </x-table.th>

                            <x-table.th class="w-4/12 hidden sm:table-cell">
                                <x-sortablelink column="name" title="{{ trans('general.name') }}" />
                            </x-table.th>

                            <x-table.th class="w-3/12 hidden text-left sm:table-cell">
                                <x-sortablelink column="values" title="{{ trans('general.price') }}" />
                            </x-table.th>

                            <x-table.th class="w-3/12 hidden text-left sm:table-cell">
                                <x-sortablelink column="type" title="{{ trans_choice('general.types', 2) }}" />
                            </x-table.th>

                            <x-table.th class="w-3/12 hidden text-left sm:table-cell">
                                <x-sortablelink column="values" title="{{ trans('general.quantity') }}" />
                            </x-table.th>

                            <x-table.th class="w-3/12 hidden text-left sm:table-cell">
                                <x-sortablelink column="values" title="{{ trans('general.limit') }}" />
                            </x-table.th>
                        </x-table.tr>
                    </x-table.thead>

                    <x-table.tbody>
                        @foreach($modifiers as $item)
                            <x-table.tr href="{{ route('inventory.modifiers.edit', $item->id) }}" data-table-list class="relative flex items-center border-b hover:bg-gray-100 px-1 group">
                                <x-table.td class="ltr:pr-6 rtl:pl-6 hidden sm:table-cell" override="class">
                                    <x-index.bulkaction.single id="{{ $item->id }}" name="{{ $item->name }}" />
                                </x-table.td>

                                <x-table.td class="w-4/12 hidden items-center truncate sm:table-cell">
                                    {{ $item->name }}

                                    @if (! $item->enabled)
                                        <x-index.disable text="{{ trans_choice('general.items', 1) }}" />
                                    @endif
                                </x-table.td>

                                <x-table.td class="w-3/12 hidden text-left sm:table-cell">
                                    {{ $item->price }}
                                </x-table.td>

                                <x-table.td class="w-3/12 hidden text-left sm:table-cell">
                                    {{ trans( 'general.' . $item->type) }}
                                </x-table.td>

                                <x-table.td class="w-3/12 hidden truncate sm:table-cell">
                                    {{ $item->quantity }}
                                </x-table.td>

                                <x-table.td class="w-3/12 hidden text-left sm:table-cell">
                                    {{ $item->limit }}
                                </x-table.td>

                                <x-table.td class="p-0" override="class">
                                    <x-table.actions :model="$item" />
                                </x-table.td>
                            </x-table.tr>
                        @endforeach
                    </x-table.tbody>
                </x-table>

                <x-pagination :items="$modifiers" />
            </x-index.container>
        @else
            <x-empty-page group="inventory" page="modifiers" docs-category="inventory" hide-button-import />
        @endif
    </x-slot>

    <x-script file="inventory/modifiers" />
</x-layouts.admin>
