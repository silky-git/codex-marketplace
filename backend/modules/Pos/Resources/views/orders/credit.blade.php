<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8; charset=ISO-8859-1" />

    <title>@setting('company.name')</title>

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
        @page {
            size: {{ setting('pos.general.printer_paper_size') }}mm, {{ setting('pos.general.printer_paper_size') }}mm;
            margin: 0;
        }

        html {
            font-size: {{ setting('pos.general.printer_paper_size') === 80 ? '13px' : '9px' }};
        }

        body {

            width: {{ setting('pos.general.printer_paper_size') }}mm;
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
                width: {{ setting('pos.general.printer_paper_size') }}mm;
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

@foreach ($order->totals_sorted as $order_total)
    @php
        $totals[$order_total->code] = $order_total->amount;
    @endphp
@endforeach

{{-- @dd($totals) --}}

<body {!! isset($print) ? 'onload="window.print();"' : '' !!}>
    <div class="receipt">
        <div class="text-center" style="padding: 10px; font-size: 14px; font-weight: 600;">
            {{ __('pos::sellreturn.credit_notes') }}
        </div>
        @if(setting('pos.general.show_logo_in_receipt'))
            <div class="mb-1 image-div">
                <img src="{{ $order->logo }}" width="75px;">
            </div>
        @endif

        <div class="text-center mb-1">
            @if (setting('company.name'))
                <div class="mb-1" style="font-weight: bold;">{{ setting('company.name') }}</div>
            @endif

            @if (setting('company.address') && setting('company.city'))
                <div class="mb-1">
                    <span>{!! nl2br(setting('company.city')) !!}</span> -
                    <span>{!! nl2br(setting('company.address')) !!}</span>
                </div>
            @endif

            @if (setting('company.phone'))
                <div>{{ __('pos::pos.customer.phone') }} : {{ setting('company.phone') }}</div>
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

            <div class=" flex justify-start" style="padding: 0px;  display: flex; justify-content: start;">
                {{ __('pos::pos.delivery') }}
            </div>
            <div class="flex justify-end" style="padding: 0px;  display: flex; justify-content: end;">
                {{ __('pos::pos.cashier') }}
            </div>

            <div style="display: flex; justify-content: space-between;  padding-top: 5px">
                @if($order->issued_at)
                    <span>{{ $order->issued_at->format('H:m A') }}</span>
                    <span>{{ $order->issued_at->format('d M Y') }}</span>
                @endif
            </div>
            @if (setting('company.tax_number'))
                <div style="display: flex; justify-content: space-between; padding-top: 5px">
                    <span>{{ __('pos::pos.customer.tax_number') }} </span> {{ setting('company.tax_number') }}
                </div>
            @endif
        </div>
        <div class=" mt-1 mb-1" style="border-top : 1px solid #292929;"></div>
        <div>
            <table style="width: 100%;">
                <thead class="space-between">
                    <th style="text-align: left">{{ trans('general.name') }}</th>
                    <th>{{ trans('general.quantity') }}</th>
                    <th>{{ trans('general.price') }}</th>
                    <th class="uppercase">{{ trans_choice('general.taxes', 1) }}</th>
                    <th style="text-align: right">{{ trans('invoices.total') }}</th>
                </thead>
        
                <tbody>
                    @foreach ($order->items as $item)
                        <tr class="space-between">
                            <td class="text-left text-small">{{ $item->name }} <br>
                                @if ($item->modifiers)
                                    @foreach ($item->modifiers as $key => $modifier)
                                    {{ $modifier->name }}{{ $key < count($item->modifiers) - 1 ? ',' : '' }}
                                    @endforeach
                                @endif
                            </td>
                            <td class="text-center text-small">{{ $item->quantity }}</td>
                            <td class="text-center text-small">{{ number_format($item->price) }}</td>
                            <td class="text-center text-small">{{ number_format($item->tax) }}</td>
                            <td class="text-right text-small">{{ number_format($item->total + $item->tax) }}</td>
                        </tr>
                        {{-- @if ($item->discount_rate)
                            <tr>
                                <td colspan="6" class="pl-2">{{ trans('pos::pos.discount') }}: {{ $item->discount_rate }}%</td>
                            </tr>
                        @endif --}}
                    @endforeach
                </tbody>
            </table>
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

                        {{ $payment['type'] }} <x-money amount="{{ $payment['amount'] }}" currency="{{ $order->currency_code }}" convert />

                    </span>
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

        @if (isset($totals['sub_total']))
            <div class="" style="display: flex; justify-content: space-between;">
                @if($lang == 'ar-SA')
                    <span>{{ trans('pos::pos.sub_total') }} <br> <sup> {{ trans('pos::pos.sub_total', [], 'en-GB') }} </sup></span>
                @else
                    <span>{{ trans('pos::pos.sub_total') }} <br> <sup> {{ trans('pos::pos.sub_total', [], 'ar-SA')  }} </sup></span>
                @endif
                <span style="display: flex; justify-content: flex-end;">
                        <x-money amount="{{ $totals['sub_total'] }}" currency="{{ $order->currency_code }}" convert />
                </span>
            </div>
        @endif

        @if (isset($totals['discount']))
            <div class="" style="display: flex; justify-content: space-between;">
                @if($lang == 'ar-SA')
                    <span>{{ trans('pos::pos.discount') }} <br> <sup> {{ trans('pos::pos.discount', [], 'en-GB') }} </sup></span>
                @else
                    <span>{{ trans('pos::pos.discount') }} <br> <sup> {{ trans('pos::pos.discount', [], 'ar-SA')  }} </sup></span>
                @endif
                <span style="display: flex; justify-content: flex-end;">
                        <x-money amount="{{ $totals['discount'] }}" currency="{{ $order->currency_code }}" convert />
                </span>
            </div>
        @endif

        @foreach ($order->totals_sorted as $tax)
            @if($tax->code == 'tax')
                <div class="mb-1" style="display: flex; justify-content: space-between;">
                    <span>{{ trans($tax->title) }}</span>
                    <span style="display: flex; justify-content: flex-end;">
                        <x-money amount="{{ $tax->amount }}" currency="{{ $order->currency_code }}" convert />
                    </span>
                </div>
            @endif
        @endforeach


        <div class="mb-1" style="font-weight: bold;  display: flex; justify-content: space-between;">
            @if($lang == 'ar-SA')
                <span>{{ trans('pos::pos.total') }} <br> <sup> {{ trans('pos::pos.total', [], 'en-GB') }} </sup></span>
            @else
                <span>{{ trans('pos::pos.total') }} <br> <sup> {{ trans('pos::pos.total', [], 'ar-SA')  }} </sup></span>
            @endif
            <span style="display: flex; justify-content: flex-end;">
                <x-money amount="{{ $totals['total'] }}" currency="{{ $order->currency_code }}" convert />
            </span>
        </div>

        <div class=" mt-1 mb-1" style="border-top : 1px solid #000000;"></div>

        <div class="col-60 barcode-div">
            <div class="text">
                <div class="col-20">
                    <div class="mt-1">
                        <img src="data:image/svg+xml;base64,{!! base64_encode(QrCode::size(100)->generate($order->ZATCAQrCodeString))!!}"  width="100" height="100" />'
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center text-small" style="padding: 10px; ">
            {{ trans('pos::pos.print_date') }} : {{ new Date() }}
        </div>
        @if(setting('pos.general.use_paper_cutter'))
            <div class="page-break"></div>
        @endif
    </div>
</body>
</html>
