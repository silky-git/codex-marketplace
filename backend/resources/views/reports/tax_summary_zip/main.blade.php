<!DOCTYPE html>
<html dir="{{ language()->direction() }}" lang="{{ app()->getLocale() }}">
<title>{!! $title = 'ddddddd' !!} - @setting('company.name')</title>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />

    <style>
        @page {
            margin-bottom: 100px 25px;
        }

        table {
            /* font-family: Arial, Helvetica, sans-serif; */
            border-collapse: collapse;
            width: 100%;
        }

        body {}

        table td,
        table th {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: right;
            direction: "{{ language()->direction() }}";
        }

        table tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        table tr:hover {
            background-color: #ddd;
        }

        * {
            font-family: DejaVu Sans, sans-serif;
        }

        header {
            position: fixed;
            top: -80px;
            height: 80px;
            background-color: #fff;
            color: white;
            text-align: center;
            line-height: 35px;
            width: 100%;
            overflow: hidden;
        }

        header::after {
            white-space: pre;
        }

        footer {
            position: fixed;
            bottom: -90px;
            height: 70px;
            background-color: #fff;
            color: white;
            text-align: center;
            line-height: 35px;
            width: 100%;
        }

        @media print {
            body {
                transform: scale(.5);
            }
        }
    </style>
</head>

<body>

    <header style="width: 100%; margin-top: 20px;">
        <img src="{{ public_path('img/Silky-Systems-1536x445.png') }}" alt="powered-by-silky-systems" width="250"
            height="50" style="float:left; margin-top:30px;" />
    </header>


    <footer>
        <hr>
        <a href="{{ trans('footer.link') }}" target="_blank" rel="noopener noreferrer"
            style="margin-top: 40px; ">{{ trans('footer.powered_by') }} {{ trans('footer.company') }}
        </a>
    </footer>
    <br>



    <h4 class="text-center">{{ $type == 'invoice' ? trans_choice('general.sales', 2) : trans_choice('general.purchases', 2) }} @lang('general.tax_summary') </h4>


    <table id="company-table" dir="{{ language()->direction() }}">
        <tr>
            <th colspan="2" class="{{ app()->getLocale() == 'ar-SA' ? ' text-left' : ' text-right ' }}">
                {{ trans('general.company_details') }}</th>
        </tr>
        <tr>
            <th class="{{ app()->getLocale() == 'ar-SA' ? ' text-left' : ' text-right ' }}">
                {{ trans_choice('general.companies', 1) }}</th>
            <th class="{{ app()->getLocale() == 'ar-SA' ? ' text-left' : ' text-right ' }}">{{ $company->name }}</th>
        </tr>
        <tr>
            <th class="{{ app()->getLocale() == 'ar-SA' ? ' text-left' : ' text-right ' }}">
                {{ trans('general.address') }}
            </th>
            <th class="{{ app()->getLocale() == 'ar-SA' ? ' text-left' : ' text-right ' }}">{{ $company->address }}
            </th>
        </tr>
        <tr>
            <th class="{{ app()->getLocale() == 'ar-SA' ? ' text-left' : ' text-right ' }}">
                {{ trans('general.tax_number') }}</th>
            <th class="{{ app()->getLocale() == 'ar-SA' ? ' text-left' : ' text-right ' }}">{{ $company->tax_number }}
            </th>
        </tr>
        <tr>
            <th>{{ trans('general.period') }}</th>
            <th>@php
                $date = is_array($report_at) && count($report_at) == 2 ? company_date($report_at[0]) . '  |  ' . company_date($report_at[1]) : company_date($report_at);
                echo $date;
            @endphp</th>
        </tr>
    </table>

    <br>

    {{-- @dd($documents) --}}

    @if (!empty($documents))

        <main>
            @foreach ($documents as $key => $document)
                <div style="page-break-after: always;">
                    <h4>{{ $document['contact_name'] }}
                        - {{ $document['contact_tax_number'] }}
                    </h4>

                    <hr />

                    <br />

                    @if (!empty($document['documents']))
                        @php

                            $tax_total = [];
                            $document_element = '';
                            $total_with_tax = 0;
                            $total_without_tax = 0;
                            $index = 0;
                        @endphp
                        @foreach ($document['documents'] as $dkey => $doc)
                            @php
                                $tax_th = '';
                                $tax_td = '';
                                $count_row_tax = 0;
                                $total_tx = 0;
                            @endphp
                            @foreach ($doc['taxes'] as $tkey => $tax)
                                @php
                                    $tax_th .= '<th>' . $tax['name'] . '</th>';
                                    $tax_td .= '<td>' . @money($tax['amount'], $doc['currency_code'], true) . '</td>';
                                    $total_tx = array_sum(array_column($doc['taxes'], $tkey));

                                    if (!isset($tax_total[$tax['name']])) {
                                        $tax_total[$tax['name']] = 0;
                                    }

                                    $tax_total[$tax['name']] += $tax['amount'];

                                    $count_row_tax++;
                                @endphp
                            @endforeach

                            @php
                                $total_with_tax += $doc['amount'];
                                $total_without_tax += $doc['amount_without_tax'];
                                $document_element .=
                                    '<tr>
                            <td>' .
                                    $dkey +
                                    1 .
                                    '</td>
                                <td>' .
                                    $doc['document_number'] .
                                    '</td>
                                    <td>' .
                                    company_date($doc['created_at']) .
                                    '</td>
                            <td> ' .
                                    @money($doc['amount_without_tax'], $doc['currency_code'], true) .
                                    '</td><td>' .
                                    @money($doc['amount'], $doc['currency_code'], true) .
                                    '</td>
                            ' .
                                    $tax_td .
                                    '
                                </tr>';

                            @endphp
                        @endforeach
                    @endif


                    <table class="border border-slate-300 px-6 py-3" id="document-table" border="1">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ trans_choice('general.numbers', 1) }}</th>
                                <th>
                                    {{ $type == 'invoice' ? trans('invoices.invoice_date') : trans('bills.bill_date') }}
                                </th>
                                <th>{{ trans('invoices.sub_total') }}</th>
                                <th>{{ trans('invoices.total') }}</th>
                                {!! $tax_th !!}
                            </tr>
                        </thead>

                        <tbody>

                            {!! $document_element !!}


                            @php
                                $tax_total = array_values($tax_total);
                            @endphp


                        <tfoot>
                            <tr>
                                <td colspan="3" style="text-align: center">Total</td>
                                <td>@money($total_without_tax, setting('default.currency'), true)</td>
                                <td>@money($total_with_tax, setting('default.currency'), true)</td>
                                @for ($i = 0; $i < $count_row_tax; $i++)
                                    <td>
                                        @if (isset($tax_total[$i]))
                                            @money($tax_total[$i], setting('default.currency'), true)
                                        @else
                                            @money(0, setting('default.currency'), true)
                                        @endif
                                    </td>
                                @endfor
                            </tr>
                        </tfoot>
                        </tbody>
                    </table>
            @endforeach
        </main>

    @endif

</body>

</html>
