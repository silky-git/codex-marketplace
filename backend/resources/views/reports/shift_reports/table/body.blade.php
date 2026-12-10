<x-table.tbody>
    @foreach ($class->tableData as $key => $row)
        <x-table.tr>
            <x-table.td class="w-2/12 py-2 ltr:text-right rtl:text-left text-black-400 text-xs" override="class">
                {{ $row['company'] }}
            </x-table.td>

            <x-table.td class="w-2/12 py-2 ltr:text-right rtl:text-left text-black-400 text-xs" override="class">
                {{ $row['user'] }}
            </x-table.td>

            <x-table.td class="w-2/12 py-2 ltr:text-right rtl:text-left text-black-400 text-xs" override="class">
                {{ $row['status'] }}
            </x-table.td>

            <x-table.td class="w-2/12 py-2 ltr:text-right rtl:text-left text-black-400 text-xs" override="class">
                {{ $row['closed_at'] }}
            </x-table.td>

            <x-table.td class="w-2/12 py-2 ltr:text-right rtl:text-left text-black-400 text-xs" override="class">
                {{ $row['warehouse'] }}
            </x-table.td>

            <x-table.td class="w-2/12 py-2 ltr:text-right rtl:text-left text-black-400 text-xs" override="class">
                {{ $row['closing_amount'] }}
            </x-table.td>

            <x-table.td class="w-2/12 py-2 ltr:text-right rtl:text-left text-black-400 text-xs" override="class">
                {{ $row['closing_notes'] }}
            </x-table.td>

            <x-table.td class="w-2/12 py-2 ltr:text-right rtl:text-left text-black-400 text-xs" override="class">
                <a href="{{ route('reports.cash_register.transactions', ['cash_register' => $key]) }}">
                    {{ trans('general.show') }}
                </a>
            </x-table.td>
        </x-table.tr>
    @endforeach
</x-table.tbody>
