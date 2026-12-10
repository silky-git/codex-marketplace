<div class="table-responsive ">
    <table class="w-full rp-border-collapse">
        <thead>
            <tr class="{{ $class->column_name_width }} border border-slate-300 px-6 py-3 cornsilk ">
                <td
                    class="{{ $class->column_name_width }} border border-slate-300 text-center text-xl text-black font-bold uppercase">
                    {{ trans_choice('general.totals', 1) }}</td>
                <td
                    class="{{ $class->column_value_width }} border border-slate-300 text-center text-black font-medium text-lg uppercase">
                    @money($class->content_footer_total['debit'], setting('default.currency'), true)</td>
                <td
                    class="{{ $class->column_value_width }} border border-slate-300 text-center text-black font-medium text-lg uppercase">
                    @money($class->content_footer_total['credit'], setting('default.currency'), true)</td>
            </tr>
        </thead>
    </table>
</div>
