<!DOCTYPE html>
{{-- <html dir="{{ language()->direction() }}" lang="{{ app()->getLocale() }}"> --}}
{{-- Disable rtl temporary --}}
<html lang="{{ app()->getLocale() }}">


<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8; charset=ISO-8859-1" />
    <meta http-equiv="cache-control" content="no-store" />


    <title>{{ trans('pos::general.name') }} - @setting('company.name')</title>

    <base href="{{ config('app.url') . '/' }}">

    {{-- TODO: check if this is needed --}}
    <x-layouts.pwa.head />

    <!-- Favicon -->
    @if ($custom_icon = setting('white-label.icon', false))
        <link rel="icon" href="{{ asset(route('uploads.get', $custom_icon)) }}" type="image/png">
    @else
        <link rel="icon" href="{{ asset('public/img/favicon.ico') }}" type="image/png">
    @endif
    <script type="text/javascript" src="{{ asset('public/plugins/jquery.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('public/plugins/moment.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('public/plugins/daterangepicker.min.js') }}"></script>
    <link rel="stylesheet" type="text/css" href="{{ asset('public/plugins/daterangepicker.css') }}" />
    <!--Icons-->
    <link rel="stylesheet" href="{{ asset('public/css/fonts/material-icons/style.css?v=' . version('short')) }}"
        type="text/css">

    <!-- Font -->
    <link rel="stylesheet" href="{{ asset('public/vendor/quicksand/css/quicksand.css?v=' . version('short')) }}"
        type="text/css">

    <!-- Css -->
    <link rel="stylesheet" href="{{ asset('public/css/element.css?v=' . version('short')) }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('public/css/app.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('modules/Pos/Resources/assets/css/app.css?v=' . module_version('pos')) }}"
        type="text/css">

    <style>
        @font-face {
            font-family: 'saudi_riyal_symbol';
            src: url('{{ asset('public/saudi_riyal_symbol-regular.ttf') }}') format('truetype');
            font-weight: normal;
            font-style: normal;
            font-display: swap;
        }

        @font-face {
            font-family: 'Tajawal';
            src: url('{{ asset('public/fonts/Tajawal-Regular.ttf') }}') format('truetype');
            font-weight: 400;
            font-style: normal;
            font-display: swap;

        }

        @font-face {
            font-family: 'Tajawal';
            src: url('{{ asset('public/fonts/Tajawal-Bold.ttf') }}') format('truetype');
            font-weight: 700;
            font-style: normal;
            font-display: swap;

        }

        .sar_symbol {
            font-family: 'saudi_riyal_symbol', sans-serif !important;
        }

        #SiteNegativeCurrencyFormats {
            font-family: 'saudi_riyal_symbol', sans-serif !important;
        }

        /* Apply Tajawal only for RTL layout */
        html[lang="ar-SA"], html[lang="ar-SA"] *{
            font-family: 'Tajawal', 'saudi_riyal_symbol' , 'element-icons',sans-serif !important;
        }

        
    </style>

    <script type="text/javascript">
        var url = '{{ url('/' . company_id()) }}';
        var app_url = '{{ config('app.url') }}';
        var aka_currency = {!! !empty($currency) ? $currency : 'false' !!};

        //nami configuraions for pos setup
        var nami_enabled = '{{ setting('pos.nami.enable_nami') }}';
        var nami_terminal_ip = '{{ setting('pos.nami.terminal_ip_address') }}';
        var nami_terminal_port = '{{ setting('pos.nami.terminal_port') }}';
        var nami_cash_register_no = '{{ setting('pos.nami.cash_register_no') }}';
        var nami_ecr_reference_no = '{{ setting('pos.nami.ecr_reference_no') }}';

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

    <script type="text/javascript">
        window.Laravel = <?php echo json_encode([
            'csrfToken' => csrf_token(),
        ]); ?>;
        window.company_id = {{ company_id() }};
    </script>

    {{ session()->forget('flash_notification') }}

    <style>
        html,
        body {
            margin: 0;
            height: 100%;
            overflow: hidden
        }
    </style>
</head>

<body class="g-sidenav-hidden bg-body overflow-overlay">
    <div id="pos">
        @if (true)
            <App company-name="{{ setting('company.name') }}" user-name="{{ user()->name }}"
                company-id="{{ company_id() }}" :currency="{{ $currency }}"
                :translations="{{ json_encode($translations) }}" currentlang="{{ app()->getLocale() }}"
                :use-barcode-scanner="{{ setting('pos.general.use_barcode_scanner') === '0' ? 'false' : 'true' }}"
                :inventory-integration="{{ $enable_inventory_integration ? 'true' : 'false' }}"
                :permissions={!! $permissions !!} paylink="{{ setting('pay-tabs.enabled') == '1' ? '1' : '0' }}"
                @if ($ticket_url) ticket_url ="{{ $ticket_url }}" @endif
                @if ($warehouse) :warehouse="{{ json_encode($warehouse) }}" @endif
                @if ($warehouses) :warehouses="{{ json_encode($warehouses) }}" @endif
                @if ($default_warehouse_id) :default-warehouse-id="{{ $default_warehouse_id }}" @endif
                @if ($top_company_category) topcategory="{{ $top_company_category }}" @endif
                @if ($item_categories) :item_categories="{{ json_encode($item_categories) }}" @endif
                @if ($item_taxes) :item_taxes="{{ json_encode($item_taxes) }}" @endif
                @if ($units) :item_units="{{ json_encode($units) }}" @endif
                @if ($not_allowed_negative_stock) :not-allowed-negative-stock="{{ $not_allowed_negative_stock }}" @endif>
            </App>
        @else
            <SelectPosBranch></SelectPosBranch>
        @endauth

</div>
@php
    function generateDynamicVersion()
    {
        $timestamp = time();
        $version = date('YmdHis', $timestamp);
        return $version;
    }
@endphp
<script src="{{ asset('public/js/modules/Pos/main.min.js?v=' . generateDynamicVersion('pos')) }}"></script>
<script></script>
</body>

</html>
