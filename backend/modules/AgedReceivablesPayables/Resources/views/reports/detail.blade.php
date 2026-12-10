<div class="text-xl">
    {{ trans('aged-receivables-payables::general.as-of-show', ['date' => company_date($class->asAt)]) }}
</div>

<table class="w-full rp-border-collapse">
    <thead>
        <tr>
            <th class="border border-slate-300 px-6 py-3 w-1/7 py-1 print-alignment">&nbsp;</th>
            @if($class->includeUpcoming)
                <th class="border border-slate-300 px-6 py-3 w-1/7 py-1 ltr:text-right rtl:text-left text-purple font-medium text-xs uppercase print-alignment">
                    <b> {{ __('aged-receivables-payables::general.upcoming') }}</b>
                </th>
            @endif
            @foreach($class->periods as $period)
                <th class="border border-slate-300 px-6 py-3 w-1/7 py-1 ltr:text-right rtl:text-left text-purple font-medium text-xs uppercase print-alignment">
                    <b> {{ $period['name'] }}</b>
                </th>
            @endforeach
            <th class="border border-slate-300 px-6 py-3 w-1/7 py-1 ltr:text-right rtl:text-left text-purple font-medium text-xs uppercase print-alignment">
                <b>{{ trans_choice('general.totals', 1) }}</b>
            </th>
        </tr>
    </thead>
    <tbody>
        @foreach($class->rows as $row)
            <tr>
                <td class="border border-slate-300 px-6 py-3 w-1/7 py-1 text-left text-black-400">
                    <b> {{ $row['key'] }} </b>
                </td>
                @if($class->includeUpcoming)
                    <td class="border border-slate-300 px-6 py-3 w-1/7 py-1 text-right text-black-400 text-xs">
                        <b>  {{ money($row['upcoming'] * 100) }} </b>
                    </td>
                @endif
                @foreach($class->periods as $period)
                    <td class="border border-slate-300 px-6 py-3 w-1/7 py-1 text-right text-black-400 text-xs">
                        <b>  {{ money($row[$period['slug']] * 100) }}</b>
                    </td>
                @endforeach
                <td class="border border-slate-300 px-6 py-3 w-1/7 py-1 text-right text-black-400 text-xs">
                    <b> {{ money($row['total'] * 100) }}</b>
                </td>
            </tr>
        @endforeach
    </tbody>
    @empty($class->footer_totals)
        <tr>
            <td class="border border-slate-300 px-6 py-3 p-2 text-center bg-red-100" colspan="{{ $class->includeUpcoming ? 7 : 6 }}">
                {{ __('aged-receivables-payables::general.no-aged-'.$class->aged_type) }}
            </td>
        </tr>
    @else
        <tfoot>
            <tr class="font-bold uppercase">
                <td class="border border-slate-300 px-6 py-3 w-1/7 py-1 text-left text-black-400 text-sm">
                    <b>{{ trans_choice('general.totals', 1) }}</b>
                </td>
                @if($class->includeUpcoming)
                    <td class="border border-slate-300 px-6 py-3 w-1/7 py-1 text-right text-black-400 text-xs">
                        <b> {{ money($class->footer_totals['upcoming'] * 100) }}</b>
                    </td>
                @endif
                @foreach($class->periods as $period)
                    <td class="border border-slate-300 px-6 py-3 w-1/7 py-1 text-right text-black-400 text-xs">
                        <b> {{ money($class->footer_totals[$period['slug']] * 100) }}</b>
                    </td>
                @endforeach
                <td class="border border-slate-300 px-6 py-3 w-1/7 py-1 text-right text-black-400 text-xs">
                    <b> {{ money($class->footer_totals['total'] * 100) }} </b>
                </td>
            </tr>
        </tfoot>
    @endempty
</table>
