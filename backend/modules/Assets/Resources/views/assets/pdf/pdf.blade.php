<!DOCTYPE html>
<html dir="{{ language()->direction() }}">

<head>
    <meta http-equiv="Content-Type" content="text/html;charset=UTF-8">
    <title>Asset</title>

    @include('assets::assets.pdf.partials.css')

</head>

<body dir="{{ language()->direction() }}" {!! isset($print) ? 'onload="window.print();"' : '' !!}>
    <div class="asset_container eng">
        <div class="asset_in_container">

            {{-- generate transaction logs --}}
            @php
                $current_value = 0;
                $next_depreciation_date = '';
                $start_date = \Carbon\Carbon::parse($asset->in_service_date)
                    ->addMonths($asset->period)
                    ->format('Y-m-d');

                $end_date = \Carbon\Carbon::today()
                    ->endOfMonth()
                    ->format('Y-m-d');

                $period = \Carbon\CarbonPeriod::create($start_date, '' . $asset->period . ' month', $end_date);

                $data = [];

                $purchase_amount = $asset->purchase_amount;
                $current_amount = 0;

                if (!empty($period)) {
                    $total_period = count($period);
                    foreach ($period as $key => $value) {
                        $data[$key]['depreciation_date'] = $value->format('Y-m-d');

                        switch ($asset->depreciation_method) {
                            case 'straight_line':
                                $data[$key]['balance'] = $purchase_amount - $asset->depreciation_value;
                                $data[$key]['depreciation_value'] = $asset->depreciation_value;

                                if ($key != 0) {
                                    $data[$key]['balance'] = $data[$key - 1]['balance'] - $asset->depreciation_value;
                                }
                                break;

                            case 'declining_balance':
                                $dec = str_replace('%', '', $asset->depreciation_percentage) / 100.0;

                                $data[$key]['depreciation_value'] = $purchase_amount * $dec;
                                $data[$key]['balance'] = $purchase_amount - $data[$key]['depreciation_value'];

                                if ($key != 0) {
                                    $data[$key]['depreciation_value'] = $data[$key - 1]['balance'] * $dec;
                                    $data[$key]['balance'] = $data[$key - 1]['balance'] - $data[$key]['depreciation_value'];
                                    $current_value = $data[$key]['balance'];
                                }

                                $next_depreciation_date = $data[$key]['depreciation_date'];

                                break;

                            default:
                                break;
                        }

                        $current_amount = $data[$key]['balance'];

                        //if key is last
                        if ($key == $total_period - 1) {
                            if ($data[$key]['balance'] <= 0) {
                                $current_amount = 0;
                            }
                        }

                        $data[$key]['title'] = trans('assets::assets.depreciation');

                        if ($data[$key]['depreciation_date'] > $asset->depreciation_end_date) {
                            break;
                        }
                    }
                }

            @endphp

            @include('assets::assets.pdf.partials.header')

            @include('assets::assets.pdf.partials.asset_details')

            @include('assets::assets.pdf.partials.transaction_details')

            @include('assets::assets.pdf.partials.footer')

        </div>

    </div>


</body>

</html>


{{-- document.getElementById("asset_dep").contentWindow.print(); --}}
