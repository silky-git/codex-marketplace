<thead class="thead-light">
    <tr class="row font-size-unset">
        <th class="{{ $class->column_name_width }}">
            {{ $class->type }}
        </th>
        @foreach($class->getHeaders('default') as $header)
            <th class="{{ $header['class'] ?? 'col' }} text-right px-0">
                {{ $header['title'] }}
            </th>
        @endforeach
        <th class="{{ $class->column_name_width }} text-right pl-0 pr-4">
            {{ trans('customer-vendor-balances::general.balance') }}
        </th>
    </tr>
</thead>
