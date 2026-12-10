{{-- <x-table.tbody>
    @foreach ($class->tableData as $key => $row)
    @if ($key != $table_key)
        @php
            continue;
        @endphp
    @endif
        @foreach ($row["taxes"] as $tax)
            @include($class->views['detail.table.row'])
        @endforeach
    @endforeach
</x-table.tbody> --}}
