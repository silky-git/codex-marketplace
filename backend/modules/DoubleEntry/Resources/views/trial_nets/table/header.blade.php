@if ($class->footer_totals[$table_key]['debit'] > 0 || $class->footer_totals[$table_key]['credit'] > 0)
    <thead>
        <tr class="{{ $class->column_name_width }} border border-slate-300 px-6 py-3 cornsilk">
            <th
                class="{{ $class->column_value_width }} border border-slate-300 text-center text-xl text-black font-bold uppercase">
                {{ $table_name }}</th>
            <th
                class="{{ $class->column_value_width }} border border-slate-300 text-center text-xl text-black font-bold uppercase">
            </th>
            <th
                class="{{ $class->column_value_width }} border border-slate-300 text-center text-xl text-black font-bold uppercase">
            </th>
        </tr>
    </thead>
@endif
