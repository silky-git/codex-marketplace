@php $grand_total = array_sum($class->footer_totals[$table]); @endphp

<tfoot>
<tr class="row rp-border-top-1 font-size-unset px-3">
    <th class="border border-slate-300 px-6 py-3 {{ $class->column_name_width }} text-uppercase text-left">{{ trans_choice('general.totals', 1) }}</th>
    @foreach($class->footer_totals[$table] as $total)
        <th class="border border-slate-300 px-6 py-3 {{ $class->column_value_width }} text-right px-0">
            @if(is_numeric($total))
                <x-money amount="{{ $total }}" currency="{{ setting('default.currency') }}" convert />
            @endif
        </th>
    @endforeach
    <th class="border border-slate-300 px-6 py-3 {{ $class->column_name_width }} text-right pl-0 pr-4">
        <x-money amount="{{ $grand_total }}" currency="{{ setting('default.currency') }}" convert />
    </th>
</tr>
</tfoot>
