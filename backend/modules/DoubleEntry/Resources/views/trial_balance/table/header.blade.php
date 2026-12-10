@if ($class->footer_totals[$table_key]['closing_debit'] > 0 || $class->footer_totals[$table_key]['closing_credit'] > 0)
    <tr class="{{ $class->column_name_width }} border border-slate-300 px-6 py-3 cornsilk ">
        <td
            class="{{ $class->column_value_width }} border border-slate-300 text-center text-xl text-black font-bold uppercase">
            {{ $table_name }}
        </td>
        <td
            class="{{ $class->column_value_width }} border border-slate-300 text-center text-xl text-black font-bold uppercase">
        </td>
        <td
            class="{{ $class->column_value_width }} border border-slate-300 text-center text-xl text-black font-bold uppercase">
        </td>
        <td
            class="{{ $class->column_value_width }} border border-slate-300 text-center text-xl text-black font-bold uppercase">
        </td>
        <td
            class="{{ $class->column_value_width }} border border-slate-300 text-center text-xl text-black font-bold uppercase">
        </td>
        <td
            class="{{ $class->column_value_width }} border border-slate-300 text-center text-xl text-black font-bold uppercase">
        </td>
        <td
            class="{{ $class->column_value_width }} border border-slate-300 text-center text-xl text-black font-bold uppercase">
        </td>
    </tr>
@endif
