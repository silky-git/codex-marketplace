@props([
    'title',
])

<head>
    @stack('head_start')

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8; charset=ISO-8859-1"/>

    <meta name="robots" content="noindex, nofollow">
    <meta name="googlebot" content="noindex">

    <title>{!! $title !!} - @setting('company.name')</title>

    <base href="{{ config('app.url') . '/' }}">

    <x-layouts.pwa.head />

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('public/img/favicon.ico') }}" type="image/png">

    <!--Icons-->
    <link rel="stylesheet" href="{{ asset('public/css/fonts/material-icons/style.css?v=' . version('short')) }}" type="text/css">

     <!-- Font -->
    {{-- <link rel="stylesheet" href="{{ asset('public/vendor/quicksand/css/quicksand.css?v=' . version('short')) }}" type="text/css"> --}}
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto"> <!-- Roboto Font -->

    <!-- Css -->
    <link rel="stylesheet" href="{{ asset('public/css//third_party/swiper-bundle.min.css?v=' . version('short')) }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('public/css/element.css?v=' . version('short')) }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('public/css/app.css?v=' . version('short')) }}" type="text/css">

    @stack('css')

    @stack('stylesheet')

    @livewireStyles

    <script type="text/javascript"><!--
        var url = '{{ url("/" . company_id()) }}';
        var app_url = '{{ config("app.url") }}';
        var aka_currency = {!! !empty($currency) ? $currency : 'false' !!};
    //--></script>

    @stack('js')

    <style>
        @font-face {
            font-family: 'saudi_riyal_symbol';
            src: url('{{ asset('public/saudi_riyal_symbol-regular.ttf') }}') format('truetype');
            font-weight: normal;
            font-style: normal;
            font-display: swap;
        }

        .sar_symbol {
            font-family: 'saudi_riyal_symbol', sans-serif !important;
        }

        #SiteNegativeCurrencyFormats {
            font-family: 'saudi_riyal_symbol', sans-serif !important;
        }

        input.v-money {
            font-family: 'saudi_riyal_symbol', sans-serif !important;
        }
    </style>

    <script type="text/javascript"><!--
        window.Laravel = <?php echo json_encode([
            'csrfToken' => csrf_token(),
        ]); ?>;

        var flash_notification = {!! (session()->has('flash_notification')) ? json_encode(session()->get('flash_notification')) : 'false' !!};
    //--></script>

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

    {{ session()->forget('flash_notification') }}

    @stack('scripts')

    @stack('head_end')
</head>
