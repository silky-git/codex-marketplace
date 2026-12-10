<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8; charset=ISO-8859-1" />

    <title>{{ $company_name }}</title>

    <base href="{{ config('app.url') . '/' }}">

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('public/img/favicon.ico') }}" type="image/png">

    <!-- Css -->
    <link rel="stylesheet" href="{{ asset('modules/Pos/Resources/assets/css/receipt.css?v=' . module_version('pos')) }}"
        type="text/css">

    <style>
        * {
            font-family: DejaVu Sans, sans-serif !important;
        }
    </style>
    <style>
        /* override size and width if $width is set */
        @php
            $width = isset($width) ? $width : 80;
        @endphp

        @page {
            size: {{ $width }}mm, {{ $width }}mm;
            margin: 0;
        }

        html {
            font-size: {{ $width === 80 ? '13px' : '9px' }};
        }

        body {

            width: {{ $width }}mm;
        }

        .page-break {
            page-break-after: always;
        }

        .barcode-div,
        .image-div {
            display: flex;
            justify-content: center;
        }

        @media only screen and (max-width: 600px) {
            body {
                margin: 0 auto;
                width: {{ $width }}mm;
            }
            .receipt {
                height: 100vh;
                overflow-y: scroll;
            }
        }
    </style>
</head>

@php
    $lang = app()->getLocale();
    $is_arabic = $lang == 'ar-SA' ? true : false;
@endphp

{{-- @foreach ($order->totals_sorted as $order_total)
    @php
        $totals[$order_total->code] = $order_total->amount;
    @endphp
@endforeach --}}

<body {!! isset($print) ? 'onload="window.print();"' : '' !!}>
    <div class="receipt pa-2">
        <div class="text-center" style="padding: 10px; font-size: 14px; font-weight: 600;">
            {{ __('pos::pos.simplified_tax_invoice') }}
        </div>
        @if (setting('pos.general.show_logo_in_receipt'))
            <div class="mb-1  image-div">
                <img src="{{ $logo }}" style="width: 75px; ">
            </div>
        @endif

        <div class="text-center mb-1">
            @if ($company_name)
                <div class="mb-1" style="font-weight: bold;">{{ $company_name }}</div>
            @endif

            @if ($company_phone)
                <div>{{ __('pos::pos.customer.phone') }} : {{ $company_phone }}</div>
            @endif

            @if (isset($barcode))
                <div class="flex flex-col text-center text-sm mb-5" style="padding-top: 14px; font-size: 12px;">
                    <div class="font-medium">
                        <img src="{{$barcode}}">
                    </div>
                    <span> {{ $order->document_number }} </span>
                </div>
            @endif
            {{-- <div class=" text-center" style="padding: 10px; font-size: 16px; font-weight: bold;">
                {{ $order->document_number }}
            </div> --}}
            @if(isset($order->key_value_options) && isset($order->key_value_options['deliverect_channel']) )
            <div class=" flex justify-start" style="padding: 0px;  display: flex; justify-content: start;">
                {{$order->key_value_options['deliverect_channel']  }}
            </div>
            @endif
            @if(isset($order->key_value_options) && isset($order->key_value_options['order_type']) )
            <div class=" flex justify-start" style="padding: 0px;  display: flex; justify-content: start;">
                {{ trans_choice('general.'.$order->key_value_options['order_type'], 1)  }}
            </div>
            @else
            <div class=" flex justify-start" style="padding: 0px;  display: flex; justify-content: start;">
                {{ __('pos::pos.delivery') }}
            </div>
            @endif

            @if(isset($order->key_value_options) && isset($order->key_value_options['table_number']) )
            <div class=" flex justify-start" style="padding: 0px;  display: flex; justify-content: start;">
                {{ trans_choice('general.table_number', 1) . ': ' . $order->key_value_options['table_number'] }}
            </div>
            @endif
            @if(isset($order->key_value_options) && isset($order->key_value_options['pickup_time']) )
            <div class=" flex justify-start" style="padding: 0px;  display: flex; justify-content: start;">
                {{ trans_choice('general.pickup_time', 1) . ': ' . $order->key_value_options['pickup_time'] }}
            </div>
            @endif
            @if(isset($order->key_value_options) && isset($order->key_value_options['delivery_address']) )
            <div class=" flex justify-start" style="padding: 0px;  display: flex; justify-content: start;">
                {{ trans_choice('general.delivery_address', 1) . ': ' . $order->key_value_options['delivery_address'] }}
            </div>
            @endif
     
            <div class="flex justify-end" style="padding: 0px;  display: flex; justify-content: end;">
                {{ __('pos::pos.cashier') }}
            </div>

            <div style="display: flex; justify-content: space-between;  padding-top: 5px">
                @if($order->issued_at)
                    <span>{{ $order->issued_at->format('H:m A') }}</span>
                    <span>{{ $order->issued_at->format('d M Y') }}</span>
                @endif
            </div>
            @if ($company_tax_number)
                <div style="display: flex; justify-content: space-between; padding-top: 5px">
                    <span>{{ __('pos::pos.customer.tax_number') }} </span> {{ $company_tax_number }}
                </div>
            @endif
        </div>
        <div class=" mt-1 mb-1" style="border-top : 1px solid #292929;"></div>
        <div class="mb-1">
            @foreach ($order->items as $item)
                <div>
                    <span class="half">{{ $item->name }} <br>
                        @if ($item->modifiers)
                            @foreach ($item->modifiers as $key => $modifier)
                                <sup>{{ $modifier->name }}{{ $key < count($item->modifiers) - 1 ? ',' : '' }} </sup>
                            @endforeach
                        @endif
                    </span>
                    <span class="half text-right">
                        {{ $order->currency->symbol . number_format($item->total, $order->currency->precision, $order->currency->decimal_mark, $order->currency->thousands_separator) }}
                    </span>
                </div>
                <div class="pl-3">{{ $item->quantity }} x {{ $order->currency->symbol . number_format($item->price, $order->currency->precision, $order->currency->decimal_mark, $order->currency->thousands_separator) }}
                </div>
                @if ($item->discount_rate)
                    <div class="pl-3">{{ trans('pos::pos.discount') }}: {{ $item->discount_rate }}%</div>
                @endif
            @endforeach
            <div class=" mt-1 mb-1" style="border-top : 1px solid #292929;"></div>
        </div>


        {{-- @foreach ($payments as $payment)
            <div>
                <div style="display: flex; justify-content: space-between;">
                    @if($lang == 'ar-SA')
                        <span>{{ trans('pos::pos.payment_method') }} <br> <sup> {{ trans('pos::pos.payment_method', [], 'en-GB') }} </sup></span>
                    @else
                        <span>{{ trans('pos::pos.payment_method') }} <br> <sup> {{ trans('pos::pos.payment_method', [], 'ar-SA')  }} </sup></span>
                    @endif
                    <span class=" mb-1">

                        {{ $payment['type'] }} <div> {{ money_form($payment['amount'], $order->currency_code, $lang) }} </div>
                        {{-- <x-money amount="{{ $payment['amount'] }}" currency="{{ $order->currency_code }}" convert /> --}}
                        {{-- @if($payment['type'] == 'بطاقة')
                            Card  <x-money amount="{{ $payment['amount'] }}" currency="{{ $order->currency_code }}" convert />

                        @else
                            {{ $payment['type'] }} <x-money amount="{{ $payment['amount'] }}" currency="{{ $order->currency_code }}" convert />

                        @endif --}}
                    {{-- </span>
                </div>
            </div>
        @endforeach --}} 

        @if ($order->items)
            <div class="" style="display: flex; justify-content: space-between;">
                @if($lang == 'ar-SA')
                    <span>{{ trans('pos::pos.total_quantity') }} <br> <sup> {{ trans('pos::pos.total_quantity', [], 'en-GB') }} </sup></span>
                @else
                    <span>{{ trans('pos::pos.total_quantity') }} <br> <sup> {{ trans('pos::pos.total_quantity', [], 'ar-SA')  }} </sup></span>
                @endif
                <span style="display: flex; justify-content: flex-end;">
                    {{ $order->items->sum('quantity') }}
                </span>
            </div>
        @endif

        @if ($sub_total)
            <div class="" style="display: flex; justify-content: space-between;">
                @if($lang == 'ar-SA')
                    <span>{{ trans('pos::pos.sub_total') }} <br> <sup> {{ trans('pos::pos.sub_total', [], 'en-GB') }} </sup></span>
                @else
                    <span>{{ trans('pos::pos.sub_total') }} <br> <sup> {{ trans('pos::pos.sub_total', [], 'ar-SA')  }} </sup></span>
                @endif
                <span style="display: flex; justify-content: flex-end;">
                        {{ $order->currency->symbol . number_format($sub_total, $order->currency->precision, $order->currency->decimal_mark, $order->currency->thousands_separator) }}
                </span>
            </div>
        @endif

        @if ($discount)
            <div class="" style="display: flex; justify-content: space-between;">
                @if($lang == 'ar-SA')
                    <span>{{ trans('pos::pos.discount') }} <br> <sup> {{ trans('pos::pos.discount', [], 'en-GB') }} </sup></span>
                @else
                    <span>{{ trans('pos::pos.discount') }} <br> <sup> {{ trans('pos::pos.discount', [], 'ar-SA')  }} </sup></span>
                @endif
                <span style="display: flex; justify-content: flex-end;">
                        {{ $order->currency->symbol . number_format($discount, $order->currency->precision, $order->currency->decimal_mark, $order->currency->thousands_separator) }}
                </span>
            </div>
        @endif

        @foreach ($taxes as $tax)
            @if($tax->code == 'tax')
                <div class="mb-1" style="display: flex; justify-content: space-between;">
                    <span>{{ trans($tax->name) }}</span>
                    <span style="display: flex; justify-content: flex-end;">
                        {{ $order->currency->symbol . number_format($tax->amount, $order->currency->precision, $order->currency->decimal_mark, $order->currency->thousands_separator) }}
                    </span>
                </div>
            @endif
        @endforeach

        {{-- @if ($change)
            <div class="mb-1" style="display: flex; justify-content: space-between;">
                @if($lang == 'ar-SA')
                    <span>{{ trans('general.change') }} <br> <sup> {{ trans('general.change', [], 'en-GB') }} </sup></span>
                @else
                    <span>{{ trans('general.change') }} <br> <sup> {{ trans('general.change', [], 'ar-SA')  }} </sup></span>
                @endif
                <span style="display: flex; justify-content: flex-end;">
                        {{ $order->currency->symbol . number_format($change, $order->currency->precision, $order->currency->decimal_mark, $order->currency->thousands_separator) }}
                </span>
            </div>
        @endif --}}

        <div class="mb-1" style="font-weight: bold;  display: flex; justify-content: space-between;">
            @if($lang == 'ar-SA')
                <span>{{ trans('pos::pos.total') }} <br> <sup> {{ trans('pos::pos.total', [], 'en-GB') }} </sup></span>
            @else
                <span>{{ trans('pos::pos.total') }} <br> <sup> {{ trans('pos::pos.total', [], 'ar-SA')  }} </sup></span>
            @endif
            <span style="display: flex; justify-content: flex-end;">
                    {{ $order->currency->symbol . number_format($total, $order->currency->precision, $order->currency->decimal_mark, $order->currency->thousands_separator) }}
            </span>
        </div>

        <div class=" mt-1 mb-1" style="border-top : 1px solid #000000;"></div>
        @if ($company_address && $company_city)
            <div class="text-center text-small" style="padding: 10px; ">
                <span>{!! nl2br($company_city) !!}</span> -
                <span>{!! nl2br($company_address) !!}</span>
            </div>
        @endif
        <div class="col-60 barcode-div">
            <div class="text">
                @if ($order->type == 'pos-order')
                    <div class="col-20">
                        <div class="mt-1">
                            {{-- <img src="data:image/svg+xml;base64,{!! base64_encode(QrCode::size(100)->generate($order->ZATCAQrCodeString)) !!}" width="100"
                                height="100" />' --}}
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <div class="text-center text-small" style="padding: 10px; ">
            {{ trans('pos::pos.print_date') }} : {{ new Date() }}
        </div>
        @if (setting('pos.general.use_paper_cutter'))
            <div class="page-break"></div>
        @endif
    </div>
</body>

</html>
