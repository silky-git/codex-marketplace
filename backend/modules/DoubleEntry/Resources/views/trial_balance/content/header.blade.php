<div class="table-responsive ">
    <table class="w-full rp-border-collapse">
        <thead>
            <tr class="border border-slate-300 px-6 py-3">
                <th class="{{ $class->column_name_width }} text-center text-xl text-purple font-bold uppercase">
                </th>
                <th colspan="2"
                    class=" text-center text-purple font-large text-x uppercase pb-4 border border-slate-300 px-6 py-3">
                    {{ trans('double-entry::general.openingBalance') }}</th>
                <th colspan="2"
                    class=" text-center  text-purple font-large text-x uppercase pb-4 border border-slate-300 px-6 py-3">
                    {{ trans('double-entry::general.transactionBalance') }}</th>
                <th colspan="2"
                    class=" text-center text-purple font-large text-x uppercase pb-4 border border-slate-300 px-6 py-3">
                    {{ trans('double-entry::general.closingBalance') }}</th>
            </tr>
            <tr class="border border-slate-300 px-6 py-3">
                <th class="{{ $class->column_name_width }}"></th>
                <th
                    class="{{ $class->column_value_width }} text-center text-purple font-medium text-xs uppercase border border-slate-300 px-6 py-3">
                    {{ trans('double-entry::general.debit') }}</th>
                <th
                    class="{{ $class->column_value_width }} text-center text-purple font-medium text-xs uppercase border border-slate-300 px-6 py-3">
                    {{ trans('double-entry::general.credit') }}</th>
                <th
                    class="{{ $class->column_value_width }} text-center text-purple font-medium text-xs uppercase border border-slate-300 px-6 py-3">
                    {{ trans('double-entry::general.debit') }}</th>
                <th
                    class="{{ $class->column_value_width }} text-center text-purple font-medium text-xs uppercase border border-slate-300 px-6 py-3">
                    {{ trans('double-entry::general.credit') }}</th>
                <th
                    class="{{ $class->column_value_width }} text-center text-purple font-medium text-xs uppercase border border-slate-300 px-6 py-3">
                    {{ trans('double-entry::general.debit') }}</th>
                <th
                    class="{{ $class->column_value_width }} text-center text-purple font-medium text-xs uppercase border border-slate-300 px-6 py-3">
                    {{ trans('double-entry::general.credit') }}</th>
            </tr>
        </thead>
    </table>
</div>
