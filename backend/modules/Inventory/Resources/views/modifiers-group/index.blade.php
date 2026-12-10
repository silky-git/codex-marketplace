<x-layouts.admin>
    <x-slot name="title">{{ trans_choice('inventory::general.modifiers-group', 2) }}</x-slot>

    <x-slot name="favorite"
        title="{{ trans_choice('inventory::general.modifiers-group', 2) }}"
        icon="tune"
        route="inventory.modifiers-group.create"
    ></x-slot>

    <x-slot name="buttons">

            <x-link href="{{ route('inventory.modifiers-group.create') }}" kind="custom" class="{{ theme_btn_primary() }}">
                {{ trans('general.title.new', ['type' => trans_choice('inventory::general.modifiers-group', 1)]) }}
            </x-link>

    </x-slot>

    <x-slot name="content">
        @if ($modifiers_group->count() || request()->get('search', false))
            <x-index.container>
                <x-index.search
                    search-string="Modules\Inventory\Models\ModifierGroup"
                    bulk-action="Modules\Inventory\BulkActions\ModifiersGroup"
                />

                <x-table>
                    <x-table.thead>
                        <x-table.tr class="flex items-center px-1">
                            <x-table.th class="ltr:pr-6 rtl:pl-6 hidden sm:table-cell" override="class">
                                <x-index.bulkaction.all />
                            </x-table.th>

                            <x-table.th class="w-10/12 hidden sm:table-cell">
                                <x-sortablelink column="name" title="{{ trans('general.name') }}" />
                            </x-table.th>

                            <x-table.th class="w-3/12 hidden text-left sm:table-cell">
                                <x-sortablelink column="values" title="{{ trans_choice('inventory::general.modifiers', 2) }}" />
                            </x-table.th>
                        </x-table.tr>
                    </x-table.thead>

                    <x-table.tbody>
                        @foreach($modifiers_group as $item)
                            <x-table.tr href="{{ route('inventory.modifiers-group.edit', $item->id) }}" data-table-list class="relative flex items-center border-b hover:bg-gray-100 px-1 group">
                                <x-table.td class="ltr:pr-6 rtl:pl-6 hidden sm:table-cell" override="class">
                                    <x-index.bulkaction.single id="{{ $item->id }}" name="{{ $item->name }}" />
                                </x-table.td>

                                <x-table.td class="w-10/12 hidden truncate sm:table-cell">
                                        <b>{{ $item->name }}</b>

                                    @if (! $item->enabled)
                                        <x-index.disable text="{{ trans_choice('general.items', 1) }}" />
                                    @endif
                                </x-table.td>

                                <x-table.td class="w-3/12 hidden truncate sm:table-cell">
                                    {{ $item->modifiers->count() }}
                                </x-table.td>

                                <x-table.td class="p-0" override="class">
                                    <x-table.actions :model="$item" />
                                </x-table.td>
                            </x-table.tr>
                        @endforeach
                    </x-table.tbody>
                </x-table>

                <x-pagination :items="$modifiers_group" />
            </x-index.container>
        @else
            <x-empty-page group="inventory" page="modifiers-group" docs-category="inventory" hide-button-import />
        @endif
    </x-slot>

    <x-script file="inventory/modifiers" />
</x-layouts.admin>
