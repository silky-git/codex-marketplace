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

        @font-face {
            font-family: 'saudi_riyal_symbol';
            src: url('{{ asset('public/saudi_riyal_symbol-regular.ttf') }}') format('truetype');
            font-weight: normal;
            font-style: normal;
            font-display: swap;
        }

        * {
            font-family: DejaVu Sans , saudi_riyal_symbol , sans-serif  !important;
        }
    </style>
    <style>
        .watermark {
            position: fixed;
            top: 50%;
            left: 25%;
            transform: translate(-50%, -50%);
            opacity: 0.9;
            font-size: 32px;
            color: #b2b2c7;
            transform: rotate(-45deg);
            z-index: -1;
        }

        /* override size and width if $width is set */
        @php
            $width = isset($width) ? $width : setting('pos.general.printer_paper_size');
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
            font-family: DejaVu Sans , saudi_riyal_symbol , sans-serif  !important;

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

        .sar_symbol {
            font-family: 'saudi_riyal_symbol', sans-serif !important;
        }

        #SiteNegativeCurrencyFormats {
            font-family: 'saudi_riyal_symbol', sans-serif !important;
        }
    </style>

    <script>
         document.addEventListener("DOMContentLoaded", function() {
            function addSymbolClass() {
                if (!document.body.innerText.includes('元')) return; // Avoid unnecessary DOM traversal

                const elements = document.querySelectorAll('body *:not(script):not(style)');
                elements.forEach(element => {
                    if (element.childNodes.length === 1 && element.textContent.includes('元')) {
                        element.classList.add('sar_symbol');
                    }
                });
            }

            // Initial run
            addSymbolClass();

            // Observe DOM changes
            const observer = new MutationObserver(mutations => {
                let shouldRun = false;

                mutations.forEach(mutation => {
                    mutation.addedNodes.forEach(node => {
                        if (node.nodeType === Node.ELEMENT_NODE) {
                            if (node.childNodes.length === 1 && node.textContent.includes(
                                    '元')) {
                                node.classList.add('sar_symbol');
                                shouldRun = true;
                            }
                        }
                    });
                });

                if (shouldRun) addSymbolClass();
            });

            observer.observe(document.body, {
                childList: true,
                subtree: true
            });
        });

    </script>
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

<body {!! isset($print) ? 'onload="window.print();"' : '' !!}>


    <div class="receipt pa-2">
        @if($order->status == 'pending')
            <div class="watermark">Pending</div>
        @endif

        <div class="text-center" style="padding: 10px; font-size: 14px; font-weight: 600;">
            {{ __('pos::pos.simplified_tax_invoice') }}
            @if($order->status == "draft")
            {{ __('general.unpaid') }}
            @endif
        </div>
        @if (setting('pos.general.show_logo_in_receipt'))
            <div class="mb-1  image-div">
                <img src="{{ $logo }}" style="width: 75px; ">
            </div>
        @endif

        <div class="text-center mb-1">

            @if (setting('company.name'))
                <div class="mb-1" style="font-weight: bold;">{{ setting('company.name') }}</div>
            @endif

            @if (!empty($warehouse_name))
                <div class="mb-1" style="font-weight: bold;">{{ $warehouse_name }}</div>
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
            @if(isset($order->key_value_options) && isset($order->key_value_options['deliverect_channel']) )
            <div class=" flex justify-start" style="padding: 0px;  display: flex; justify-content: start;">
                {{$order->key_value_options['deliverect_channel']  }}
            </div>
            @endif
            @if (setting('company.main_company_category') == "F&B")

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

            @endif


            <div style="display: flex; justify-content: space-between; padding-top: 5px">
                <span>{{ __('pos::pos.served_by') }} </span> {{ $served_by }}
            </div>

            <div style="display: flex; justify-content: space-between;  padding-top: 5px">
                @if($order->issued_at)
                    {{-- <span>{{$order->issued_at}}</span> --}}
                    <span>{{ $order->issued_at->format('H:i:s') }}</span>
                    <span>{{ $order->issued_at->format('d M Y') }}</span>
                @endif
            </div>
            @if (setting('company.tax_number'))
                <div style="display: flex; justify-content: space-between; padding-top: 5px">
                    <span>{{ __('pos::pos.customer.tax_number') }} </span> {{ setting('company.tax_number') }}
                </div>
            @endif

            @if (setting('company.cr_number'))
            <div style="display: flex; justify-content: space-between; padding-top: 5px">
                <span>{{ __('pos::pos.company.cr_number') }} </span> {{ setting('company.cr_number') }}
            </div>
        @endif

            @if(!empty($order->contact))
            @if (setting('pos.general.display_customer_name'))
                <div style="display: flex; justify-content: space-between; padding-top: 5px">
                    <span>{{ __('pos::pos.customer.name') }} </span> {{ $order->contact->name }}
                </div>
            @endif

            @if (setting('pos.general.display_customer_address'))
                <div style="display: flex; justify-content: space-between; padding-top: 5px">
                    <span>{{ __('pos::pos.customer.address') }} </span> {{ $order->contact->location }}
                </div>
            @endif

            @if (setting('pos.general.display_customer_tax_number'))
                <div style="display: flex; justify-content: space-between; padding-top: 5px">
                    <span>{{ __('pos::pos.customer.customer_tax_number') }} </span> {{ $order->contact->tax_number }}
                </div>
            @endif
            @endif

            {{-- @if (!empty($order->itbaVisitors))
            <div style="display: flex; justify-content: space-between; padding-top: 5px">
                <span>{{ __('general.visitors') }} :</span>
            </div>
            @foreach($order->itbaVisitors as $visitor)
            <div style="display: flex; justify-content: space-between; padding-top: 5px">
                <span>{{ __('general.visitor_name') }} : </span> {{ $visitor->first_name }}
            </div>
            <div style="display: flex; justify-content: space-between; padding-top: 5px">
                <span>{{ __('general.visitor_national_id') }} : </span> {{ $visitor->id_number }}
            </div>
            @endforeach
             @endif

            @if (!empty($order->itbaVehicles))
            <div style="display: flex; justify-content: space-between; padding-top: 5px">
                <span>{{ __('general.vehicles') }} :</span>
            </div>
            @foreach($order->itbaVehicles as $vehicle)
            <div style="display: flex; justify-content: space-between; padding-top: 5px">
                <span>{{ __('general.vehicle_model') }} : </span> {{ $vehicle->model }}
            </div>
            <div style="display: flex; justify-content: space-between; padding-top: 5px">
                <span>{{ __('general.vehicle_plate_number') }} : </span> {{ $vehicle->plate_number }}
            </div>
            @endforeach
             @endif --}}

        </div>
        <div class="mt-1 mb-1" style="border-top : 1px solid #292929;"></div>

        <div>
            <table style="width: 100%;">
                <thead class="space-between">
                    <th style="text-align: left">{{ trans('general.name') }}</th>
                    @if(setting('company.main_company_category') == "F&B")
                        <th>{{ trans('general.status') }}</th>
                    @endif
                    <th>{{ trans('general.quantity') }}</th>
                    <th>{{ trans('general.price') }}</th>
                    <th class="uppercase">{{ trans_choice('general.taxes', 1) }}</th>
                    <th style="text-align: right">{{ trans('invoices.total') }}</th>
                </thead>

                <tbody>
                    @foreach ($order->items as $item)
                        <tr class="space-between">

                            <td class="text-left text-small">
                                @if(isset($item->item) && method_exists($item->item, 'getTranslations'))
                                     @foreach($item->item->getFormattedTranslations('name') as $name)
                                        {{ $name }} <br>
                                    @endforeach
                                 @else
                                    {{ $item->name }}
                                  @endif

                                @if ($item->modifiers)
                                    @foreach ($item->modifiers as $key => $modifier)
                                    {{ $modifier->name }}{{ $key < count($item->modifiers) - 1 ? ',' : '' }}
                                    @endforeach
                                @endif
                            </td>
                            @if(setting('company.main_company_category') == "F&B")
                             <td class="text-center text-small">{{ $item->status }}</td>
                            @endif
                            <td class="text-center text-small">{{ $item->quantity }}</td>
                            <td class="text-center text-small ">{{ money_format($item->price, $order->currency_code, $lang,false) }}</td>
                            <td class="text-center text-small ">{{ money_format($item->tax, $order->currency_code, $lang,false)  }}</td>
                            <td class="text-right text-small ">{{  money_format($item->total + $item->tax, $order->currency_code, $lang,false) }}</td>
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


        @foreach ($payments as $payment)
            <div>
                <div style="display: flex; justify-content: space-between;">
                    @if($lang == 'ar-SA')
                        <span>{{ trans('pos::pos.payment_method') }} <br> <sup> {{ trans('pos::pos.payment_method', [], 'en-GB') }} </sup></span>
                    @else
                        <span>{{ trans('pos::pos.payment_method') }} <br> <sup> {{ trans('pos::pos.payment_method', [], 'ar-SA')  }} </sup></span>
                    @endif
                    <span class=" mb-1">

                        {{ $payment['type'] }} <div class=""> {{ money_format($payment['amount'], $order->currency_code, $lang) }} </div>
                        {{-- <x-money amount="{{ $payment['amount'] }}" currency="{{ $order->currency_code }}" convert /> --}}
                        {{-- @if($payment['type'] == 'بطاقة')
                            Card  <x-money amount="{{ $payment['amount'] }}" currency="{{ $order->currency_code }}" convert />

                        @else
                            {{ $payment['type'] }} <x-money amount="{{ $payment['amount'] }}" currency="{{ $order->currency_code }}" convert />

                        @endif --}}
                    </span>
                </div>

                @if (!empty($payment['mada_approved_ref']))
                <div style="display: flex; justify-content: space-between;">
                    @if($lang == 'ar-SA')
                        <span>{{ trans('pos::pos.approved_code') }} <br> <sup> {{ trans('pos::pos.approved_code', [], 'en-GB') }} </sup></span>
                    @else
                        <span>{{ trans('pos::pos.approved_code') }} <br> <sup> {{ trans('pos::pos.approved_code', [], 'ar-SA')  }} </sup></span>
                    @endif
                    <span class=" mb-1">
                        {{ $payment['mada_approved_ref'] }}
                    </span>
                </div>
                @endif

            </div>

            @if($loop->count > 1)
            <hr style="border: 0; border-top: 1px dashed #000;">
            @endif

        @endforeach

        @if (isset($tran_ref) && !empty($tran_ref))

        <div class="" style="display: flex; justify-content: space-between;">
            @if($lang == 'ar-SA')
                <span>{{ trans('pos::pos.transfer_reference') }} <br> <sup> {{ trans('pos::pos.transfer_reference', [], 'en-GB') }} </sup></span>
            @else
                <span>{{ trans('pos::pos.transfer_reference') }} <br> <sup> {{ trans('pos::pos.transfer_reference', [], 'ar-SA')  }} </sup></span>
            @endif
            <span style="display: flex; justify-content: flex-end;">
                {{ $tran_ref }}
            </span>
        </div>
        @endif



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

        @if ($totals['sub_total'])
            <div class="" style="display: flex; justify-content: space-between;">
                @if($lang == 'ar-SA')
                    <span>{{ trans('pos::pos.sub_total') }} <br> <sup> {{ trans('pos::pos.sub_total', [], 'en-GB') }} </sup></span>
                @else
                    <span>{{ trans('pos::pos.sub_total') }} <br> <sup> {{ trans('pos::pos.sub_total', [], 'ar-SA')  }} </sup></span>
                @endif
                <span style="display: flex; justify-content: flex-end; " class="">
                        {{ money_format($totals['sub_total'], $order->currency_code, $lang) }}
                </span>
            </div>
        @endif

        @if ($order->discount_amount)
            <div class="" style="display: flex; justify-content: space-between;">
                @if($lang == 'ar-SA')
                    <span>{{ trans('pos::pos.discount') }} <br> <sup> {{ trans('pos::pos.discount', [], 'en-GB') }} </sup></span>
                @else
                    <span>{{ trans('pos::pos.discount') }} <br> <sup> {{ trans('pos::pos.discount', [], 'ar-SA')  }} </sup></span>
                @endif
                <span style="display: flex; justify-content: flex-end;" class="">
                        {{ money_format($order->discount_amount, $order->currency_code, $lang) }}
                </span>
            </div>
        @endif

        @foreach ($order->totals_sorted as $tax)
            @if($tax->code == 'tax')
                <div class="mb-1" style="display: flex; justify-content: space-between;">
                    <span>{{ trans($tax->title) }}</span>
                    <span style="display: flex; justify-content: flex-end;" class="">
                        {{ money_format($tax->amount, $order->currency_code, $lang) }}
                    </span>
                </div>
            @endif
        @endforeach

        @if ($change)
            <div class="mb-1" style="display: flex; justify-content: space-between;">
                @if($lang == 'ar-SA')
                    <span>{{ trans('general.change') }} <br> <sup> {{ trans('general.change', [], 'en-GB') }} </sup></span>
                @else
                    <span>{{ trans('general.change') }} <br> <sup> {{ trans('general.change', [], 'ar-SA')  }} </sup></span>
                @endif
                <span style="display: flex; justify-content: flex-end;" class="">
                        {{ money_format($change, $order->currency_code, $lang) }}
                </span>
            </div>
        @endif

        @if(!empty($remaining_amount))
        <div class="mb-1" style="font-weight: bold;  display: flex; justify-content: space-between;">
            @if($lang == 'ar-SA')
                <span>{{ trans('pos::pos.remaining_amount') }} <br> <sup> {{ trans('pos::pos.remaining_amount', [], 'en-GB') }} </sup></span>
            @else
                <span>{{ trans('pos::pos.remaining_amount') }} <br> <sup> {{ trans('pos::pos.remaining_amount', [], 'ar-SA')  }} </sup></span>
            @endif
            <span style="display: flex; justify-content: flex-end;" class="">
                    {{ money_format($remaining_amount, $order->currency_code, $lang) }}
            </span>
        </div>
        @endif

        <div class="mb-1" style="font-weight: bold;  display: flex; justify-content: space-between;">
            @if($lang == 'ar-SA')
                <span>{{ trans('pos::pos.total') }} <br> <sup> {{ trans('pos::pos.total', [], 'en-GB') }} </sup></span>
            @else
                <span>{{ trans('pos::pos.total') }} <br> <sup> {{ trans('pos::pos.total', [], 'ar-SA')  }} </sup></span>
            @endif
            <span style="display: flex; justify-content: flex-end;" class="">
                    {{ money_format($total, $order->currency_code, $lang) }}
            </span>
        </div>

        <div class=" mt-1 mb-1" style="border-top : 1px solid #000000;"></div>

        @if (setting('company.address') && setting('company.city'))
            <div class="text-center text-small" style="padding: 10px; ">
                <span>{!! nl2br(setting('company.city')) !!}</span> -
                <span>{!! nl2br(setting('company.address')) !!}</span>
            </div>
        @endif

        @if($order->status != 'pending')
            <div class="col-60 barcode-div">
                <div class="text">
                    @if ($order->type == 'pos-order' && $order->status != "draft"  && $order->status != "draft")
                        <div class="col-20">
                            <div class="mt-1">
                                <img src="data:image/svg+xml;base64,{!! base64_encode(QrCode::size(150)->generate($order->ZATCAQrCodeString)) !!}" width="150"
                                    height="150" />'
                            </div>
                        </div>
                        @endif
                </div>
            </div>
        @endif

        @if(!empty($order->notes))
        <div class="text-center text-small" style="padding: 10px; max-width: 300px; word-wrap: break-word;">
            <b>Note : </b>
            <br>
            {{ $order->notes }}
        </div>
        @endif





        @if($order->issued_at)
        <div class="text-center text-small" style="padding: 10px; ">
            {{ trans('pos::pos.print_date') }} : {{  $order->issued_at->format('d M Y H:i:s') }}
        </div>
        @endif

        @if($order->footer)
        <div class="text-center text-small" style="padding: 10px; max-width: 300px; word-wrap: break-word;">
            <br>
            <br>
            {{ $order->footer }}
        </div>
        @endif

        @if (setting('pos.general.use_paper_cutter'))
            <div class="page-break"></div>
        @endif
    </div>
</body>

</html>
