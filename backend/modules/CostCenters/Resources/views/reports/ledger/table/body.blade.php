@if (!empty($class->chart_class))
    <div class="w-full bg-white rounded shadow chart-div">
        {!! $class->chart_class->container() !!}
    </div>

    @push('scripts_end')
        {{ $class->chart_class->script() }}
    @endpush
@endif



@push('css')
    <style type="text/css">
        table.cost-center-table {
            border-collapse: collapse;
            border-spacing: 0;
            width: 100%;
            border: 1px solid;
        }

        table.cost-center-table tbody tr td {
            border: 1px solid;
        }

        table.cost-center-table thead tr th {
            border: 1px solid;
        }

        @media print {
            body {
                -webkit-print-color-adjust: exact;
            }

            .chart-div {
                display: none;
            }
        }
    </style>
@endpush

<hr class="border-b border-gray-300 my-8 mx-4">

<div class="flex flex-wrap -mx-3 mb-6">
    <table cellspacing="0" cellpadding="4" width="100%"
        class="w-full rp-border-collapse cost-center-table no-collapse fixed-table-head" style="border: 1px solid;">
        <thead style="border: 1px solid;">
            <tr class="report-results-head" style="border: 1px solid;">
                <th rowspan="2" class="first-column no-sort" style="width: 66px;">
                    {{ trans('cost-centers::general.id') }}
                </th>
                <th rowspan="2" class="first-column no-sort" style="width: 172px;">
                    {{ trans('cost-centers::general.date') }}</th>
                <th class="first-column no-sort" colspan="2" style="width: 357px;">
                    {{ trans('cost-centers::general.journal_account') }}</th>
                <th rowspan="2" class="first-column no-sort" style="width: 133px;">
                    {{ trans('cost-centers::general.journal_no') }}</th>
                <th rowspan="2" class="first-column no-sort" style="width: 251px;">
                    {{ trans('cost-centers::general.description') }}</th>
                <th rowspan="2" class="first-column no-sort" style="width: 100px;">
                    {{ trans('cost-centers::general.percent') }}</th>
                <th colspan="2" class="first-column no-sort" style="width: 285px;">
                    {{ trans('cost-centers::general.transaction') }}</th>
                <th colspan="2" class="first-column no-sort" style="width: 283px;">
                    {{ trans('cost-centers::general.balance') }}</th>

            </tr>

            <tr class="report-results-head" style="border: 1px solid;">
                <th class="first-column no-sort" style="width: 115px;">{{ trans('cost-centers::general.code') }}</th>
                <th class="first-column no-sort" style="width: 242px;">{{ trans('cost-centers::general.name') }}</th>

                <th class="first-column no-sort" style="width: 175px;">{{ trans('cost-centers::general.debit') }}</th>
                <th class="first-column no-sort" style="width: 110px;">{{ trans('cost-centers::general.credit') }}</th>
                <th class="first-column no-sort" style="width: 126px;">{{ trans('cost-centers::general.debit') }}</th>
                <th class="first-column no-sort" style="width: 157px;">{{ trans('cost-centers::general.credit') }}</th>
            </tr>
        </thead>
        <tbody>
            @php
                $total_trans_debit = 0;
                $total_trans_credit = 0;
                $bal_trans_credit = 0;
                $bal_trans_debit = 0;
            @endphp
            @foreach ($class->tableData as $items)
                <tr class="empty-row">
                    <td class="empty-row" colspan="11">&nbsp;</td>
                </tr>
                <tr class="sub-head">
                    <td colspan="11" class="sub-head" style="background-color: #80808040;">{{ $items['name'] }}</td>
                </tr>

                @php
                    $trans_credit_sub_total = 0;
                    $trans_debit_sub_total = 0;
                    $bal_debit_sub_total = 0;
                    $bal_credit_sub_total = 0;
                @endphp
                @foreach ($items['record'] as $key => $item)
                    <tr class="indent-td">
                        <td>{{ $item['id'] }}</td>
                        <td>{{ company_date($item['issued_at']) }}</td>
                        <td>{{ $item['account_code'] }}</td>
                        <td>{{ $item['account_name'] }}</td>
                        <td>{!! $item['journal_link'] !!}</td>
                        <td>{{ $item['description'] }}</td>
                        <td>{{ $item['precentage'] }} % </td>
                        <td>@money($item['debit'], setting('default.currency'), true)</td>
                        <td>@money($item['credit'], setting('default.currency'), true)</td>
                        <td>@money($item['balance_debit'], setting('default.currency'), true)</td>
                        <td>@money($item['balance_credit'], setting('default.currency'), true)</td>
                    </tr>

                    @php
                        $trans_credit_sub_total += $item['credit'];
                        $trans_debit_sub_total += $item['debit'];
                        $bal_debit_sub_total += 0;
                        $bal_credit_sub_total = 0;

                        $total_trans_debit += $item['debit'];
                        $total_trans_credit += $item['credit'];
                        $bal_trans_debit = 0;
                        $bal_trans_credit = 0;

                    @endphp
                @endforeach
                <tr class="subtotal">
                    <td colspan="7">{{ trans('cost-centers::general.sub_total') }}</td>
                    <td class="">@money($trans_debit_sub_total, setting('default.currency'), true)</td>
                    <td class="">@money($trans_credit_sub_total, setting('default.currency'), true)</td>
                    <td class="">@money($bal_debit_sub_total, setting('default.currency'), true)</td>
                    <td class="">@money($bal_credit_sub_total, setting('default.currency'), true)</td>
                </tr>
                <tr class="empty-row">
                    <td class="empty-row" colspan="11">&nbsp;</td>
                </tr>
            @endforeach

            <tr class="section-net">
                <td colspan="7" class="first-column">{{ trans('cost-centers::general.total') }}</td>
                <td class="">@money($total_trans_debit, setting('default.currency'), true)</td>
                <td class="">@money($total_trans_credit, setting('default.currency'), true)</td>
                <td class="">@money($bal_trans_debit, setting('default.currency'), true)</td>
                <td class="">@money($bal_trans_credit, setting('default.currency'), true)</td>
            </tr>

        </tbody>

    </table>

</div>
