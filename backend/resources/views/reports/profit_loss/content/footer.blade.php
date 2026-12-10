<div class="overflow-x-visible mb-8">
    <table class="w-full rp-border-collapse">
        <tbody>
            <tr class="border border-slate-300 px-6 py-3">
                <td class="border border-slate-300 px-6 py-3 {{ $class->column_name_width }} w-24 ltr:text-left rtl:text-right text-black-400 uppercase font-bold">
                    {{ trans('reports.net_profit') }}
                </td>

                @foreach($class->net_profit as $profit)
                <td class="border border-slate-300 px-6 py-3 {{ $class->column_value_width }} ltr:text-right rtl:text-left text-black-400 font-medium text-xs print-alignment">
                    <x-money :amount="$profit" :currency="default_currency()" convert />
                </td>
                @endforeach

                <td class="border border-slate-300 px-6 py-3 {{ $class->column_name_width }} ltr:text-right rtl:text-left text-black-400 font-medium text-xs print-alignment">
                    <x-money :amount="array_sum($class->net_profit)" :currency="default_currency()" convert />
                </td>
            </tr>
        </tbody>
    </table>
</div>
