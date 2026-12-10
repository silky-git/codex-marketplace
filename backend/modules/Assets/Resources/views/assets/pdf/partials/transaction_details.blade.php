@if (!empty($data))

<table class="wid100 sec-table calc">

    <tbody>
        <tr>
            <td class="head"><b>@lang('assets::assets.transactions_log')</b>
                <br><br>
            </td>
        </tr>
        <tr>

            <td>

                <table class="asset-table table table-bordered ">
                    <tbody>
                        <tr>
                            <th>@lang('assets::assets.date')</th>
                            <th>@lang('assets::assets.transaction')</th>
                            <th>@lang('assets::assets.amount')</th>
                            <th>@lang('assets::assets.balance')</th>
                        </tr>
                        <tr>
                            <td>{{ company_date($asset->purchase_date) }}</td>
                            <td>@lang('assets::assets.purchase')</td>
                            <td>@money($asset->purchase_amount, setting('default.currency'), true)</td>
                            <td>@money($asset->purchase_amount, setting('default.currency'), true)</td>
                        </tr>


                        @foreach ($data as $item)
                            @php
                                if ($item['balance'] < 0) {
                                    break;
                                }
                                $current_amount = $loop->last ? $item['balance'] ?? 0 : 0;
                                @endphp
                            <tr>
                                <td>{{ company_date($item['depreciation_date']) }}</td>
                                <td>{{ $item['title'] }}</td>
                                <td> - @money($item['depreciation_value'], setting('default.currency'), true)</td>
                                <td>@money($item['balance'], setting('default.currency'), true)</td>
                            </tr>
                            @endforeach

                        </tbody>

                    <tfoot>
                        <tr>
                            <td>@lang('assets::assets.current_value')</td>
                            <td colspan="2" style="text-align: right"></td>
                            <td>@money($current_amount, setting('default.currency'), true)</td>
                        </tr>
                    </tfoot>
                </table>


            </td>

        </tr>

    </tbody>
</table>

@endif
