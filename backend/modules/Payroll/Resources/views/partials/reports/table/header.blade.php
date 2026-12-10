<thead class="thead-light">
    <tr class="row font-size-unset">
        @if (($table == 'default') && !empty($class->groups))
            <th class="border border-slate-300 px-6 py-3 {{ $class->column_name_width }}">{{ $class->groups[$class->model->settings->group] }}</th>
        @else
            <th class="border border-slate-300 px-6 py-3 {{ $class->column_name_width }}">{{ $table }}</th>
        @endif
        @foreach($class->columns as $column)
            <th class="border border-slate-300 px-6 py-3 {{ $class->column_value_width }} text-right px-0">{{ $column }}</th>
        @endforeach
        <th class="border border-slate-300 px-6 py-3 {{ $class->column_name_width }} text-right pl-0 pr-4">{{ trans_choice('general.totals', 1) }}</th>
    </tr>
</thead>
