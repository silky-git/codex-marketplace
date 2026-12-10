<x-table.thead class="">
    <x-table.tr class="border-b border-gray flex items-center px-1">
        @foreach($class->dates as $date)
            <x-table.th class="w-2/12 py-2 rtl:text-left text-black-400 text-xs font-bold" override="class">
                {{ $date }}
            </x-table.th>
        @endforeach
    </x-table.tr>
</x-table.thead>
