<x-layouts.admin>
    <x-slot name="title">{{ trans_choice('inventory::general.manufacturers', 2) }}</x-slot>

    <x-slot name="favorite" title="{{ trans_choice('inventory::general.manufacturers', 2) }}" icon="tune"
        route="inventory.manufacturers.create"></x-slot>

    <x-slot name="buttons">

        <x-link href="{{ route('inventory.manufacturers.create') }}" kind="custom" class="{{ theme_btn_primary() }}">
            {{ trans('general.title.new', ['type' => trans_choice('inventory::general.manufacturers', 1)]) }}
        </x-link>

    </x-slot>

    <x-slot name="content">
        @if ($manufacturers->count() || request()->get('search', false))
            <x-index.container>

                <x-table>
                    <x-table.thead>
                        <x-table.tr class="flex items-center px-1">
                            <x-table.th class="ltr:pr-6 rtl:pl-6 hidden sm:table-cell" override="class">
                                <x-index.bulkaction.all />
                            </x-table.th>

                            <x-table.th class="w-3/12 hidden sm:table-cell">
                                <x-sortablelink column="name" title="{{ trans('general.name') }}" />
                            </x-table.th>

                            <x-table.th class="w-8/12 hidden text-left sm:table-cell">
                                <x-sortablelink column="description" title="{{ trans_choice('general.description', 1) }}" />
                            </x-table.th>

                            <x-table.th class="w-3/12 hidden text-left sm:table-cell">
                                <x-sortablelink column="item" title="{{ trans_choice('inventory::general.items', 1) }}" />
                            </x-table.th>

                            <x-table.th class="w-3/12 hidden text-left sm:table-cell">
                                <x-sortablelink column="quantity" title="{{ trans_choice('general.quantity', 1) }}" />
                            </x-table.th>
                        </x-table.tr>
                    </x-table.thead>

                    <x-table.tbody>
                        @foreach ($manufacturers as $item)
                            <x-table.tr href="{{ route('inventory.manufacturers.show', $item->id) }}" data-table-list
                                class="relative flex items-center border-b hover:bg-gray-100 px-1 group">
                                <x-table.td class="ltr:pr-6 rtl:pl-6 hidden sm:table-cell" override="class">
                                    <x-index.bulkaction.single id="{{ $item->id }}" name="{{ $item->name }}" />
                                </x-table.td>

                                <x-table.td class="w-3/12 hidden truncate sm:table-cell">
                                    <b>{{ $item->name }}</b>

                                    @if (!$item->enabled)
                                        <x-index.disable text="{{ trans_choice('general.items', 1) }}" />
                                    @endif
                                </x-table.td>

                                <x-table.td class="w-8/12 hidden truncate sm:table-cell">
                                    <b>{{ $item->description }}</b>
                                </x-table.td>   

                                <x-table.td class="w-3/12 hidden truncate sm:table-cell">
                                    <b>{{ $item->manufacturerItem->item->name }}</b>
                                </x-table.td>

                                <x-table.td class="w-3/12 hidden truncate sm:table-cell">
                                    <b>{{ $item->manufacturerItem->quantity }}</b>
                                </x-table.td>

                                <x-table.td class="p-0" override="class">
                                    <x-table.actions :model="$item" />
                                </x-table.td>
                            </x-table.tr>
                        @endforeach
                    </x-table.tbody>
                </x-table>

                <x-pagination :items="$manufacturers" />
            </x-index.container>
        @else
            <x-empty-page group="inventory" page="manufacturers" docs-category="inventory" hide-button-import />
        @endif
    </x-slot>

    <x-script file="inventory/manufacturer" />
</x-layouts.admin>




