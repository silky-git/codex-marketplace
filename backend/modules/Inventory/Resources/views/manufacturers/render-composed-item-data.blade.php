<x-table>
    <x-table.thead>
        <x-table.tr class="flex items-center px-1">
            <x-table.th class="w-4/12 sm:w-4/12">{{ trans_choice('general.name', 1) }}</x-table.th>
            <x-table.th class="w-3/12 hidden sm:table-cell">{{ trans('inventory::general.aviliable_quantity') }}</x-table.th>
            <x-table.th class="w-3/12 hidden sm:table-cell">{{ trans('inventory::general.required_quantity') }}</x-table.th>
        </x-table.tr>
    </x-table.thead>
    <x-table.tbody>
        @foreach ($composedItemArray as $item)
            <x-table.tr data-table-list class="relative flex items-center border-b hover:bg-gray-100 px-1 group">
                <x-table.td class="w-4/12 sm:w-4/12" >{{ $item['name'] }}</x-table.td>
                <x-table.td class="w-3/12 hidden sm:table-cell">{{ $item['aviliable_quantity'] }}</x-table.td>
                <x-table.td class="w-3/12 hidden sm:table-cell">{{ $item['required_quantity'] }}</x-table.td>
            </x-table.tr>
        @endforeach
    </x-table.tbody>
</x-table>
