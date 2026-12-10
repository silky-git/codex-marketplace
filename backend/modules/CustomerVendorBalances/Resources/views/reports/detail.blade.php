<div class="text-xl">
    {{  $class->model->name }}
</div>

<table class="w-full rp-border-collapse">
    <thead>
        <tr>
            <th class="w-1/7 py-1 print-alignment">&nbsp;</th>

            @foreach($class->headers as $header)
                <th class="w-1/7 py-1 ltr:text-right rtl:text-left text-purple font-medium text-xs uppercase print-alignment">
                    {{ $header }}
                </th>
            @endforeach
            <th class="w-1/7 py-1 ltr:text-right rtl:text-left text-purple font-medium text-xs uppercase print-alignment">
                {{ trans_choice('general.totals', 1) }}
            </th>
        </tr>
    </thead>
    <tbody>
        @foreach($class->rows as $row)
            <tr>
                <td class="w-1/7 py-1 text-left text-black-400">
                    {{ $row['name'] }}
                </td>

                @foreach($class->headers as $key => $header)
                    <td class="w-1/7 py-1 text-right text-black-400 text-xs">
                        {{ money($row[$key] * 100)  }}
                    </td>
                @endforeach
                <td class="w-1/7 py-1 text-right text-black-400 text-xs">
                    {{ money($row['total'] * 100)  }}
                </td>
            </tr>
        @endforeach
    </tbody>
    @empty($class->footer_totals)
        <tr>
            <td class="p-2 text-center bg-red-100" colspan="{{ $class->includeUpcoming ? 7 : 6 }}">
                {{ __('customer-vendor-balances::general.no-aged-'.$class->aged_type) }}
            </td>
        </tr>
    @else
        <tfoot>
            <tr class="font-bold uppercase">
                <td class="w-1/7 py-1 text-left text-black-400 text-sm">
                    {{ trans_choice('general.totals', 1) }}
                </td>
                @foreach($class->headers as $key => $header)
                    <td class="w-1/7 py-1 text-right text-black-400 text-xs">
                        {{ money($class->footer_totals[$key] * 100) }}
                    </td>
                @endforeach
                <td class="w-1/7 py-1 text-right text-black-400 text-xs">
                    {{ money($class->footer_totals['total'] * 100) }}
                </td>
            </tr>
        </tfoot>
    @endempty
</table>
