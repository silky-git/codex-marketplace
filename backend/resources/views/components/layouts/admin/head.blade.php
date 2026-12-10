@props(['metaTitle', 'title'])

<head>
    @stack('head_start')

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8; charset=ISO-8859-1" />

    <title>{!! !empty($metaTitle) ? $metaTitle : $title !!} - @setting('company.name')</title>

    <base href="{{ config('app.url') . '/' }}">

    <meta name="robots" content="noindex, nofollow">
    <meta name="googlebot" content="noindex">
    @if (auth()->check())
    <meta name="company_id" content="{{ company_id() }}">
    <meta name="company_name" content="{{ optional(company())->name ?? '' }}">
    @endif
    <x-layouts.pwa.head />

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('public/img/favicon.ico') }}" type="image/png">

    <!--Icons-->
    <link rel="stylesheet" href="{{ asset('public/css/fonts/material-icons/style.css?v=' . version('short')) }}"
        type="text/css">

    <!-- Font -->
    {{--
    <link rel="stylesheet" href="{{ asset('public/vendor/quicksand/css/quicksand.css?v=' . version('short')) }}"
        type="text/css"> --}}
    <link rel="stylesheet" href="{{ asset('public/fonts/IBMPlexSans-Regular.ttf') }}">
    <link rel="stylesheet" href="{{ asset('public/fonts/IBMPlexSansArabic-Regular.ttf') }}">


    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.0/jquery.min.js"
        integrity="sha512-3gJwYpMe3QewGELv8k/BX9vcqhryRdzRMxVfq6ngyWXwo03GFEzjsUm8Q7RZcHPHksttq7/GFoxjCVUjkjvPdw=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.18.1/moment.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-daterangepicker/3.0.5/daterangepicker.min.js"
        integrity="sha512-mh+AjlD3nxImTUGisMpHXW03gE6F4WdQyvuFRkjecwuWLwD2yCijw4tKA3NsEFpA1C3neiKhGXPSIGSfCYPMlQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-daterangepicker/3.0.5/daterangepicker.css"
        integrity="sha512-gp+RQIipEa1X7Sq1vYXnuOW96C4704yI1n0YB9T/KqdvqaEgL6nAuTSrKufUX3VBONq/TPuKiXGLVgBKicZ0KA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Css -->
    <link rel="stylesheet" href="{{ asset('public/css//third_party/swiper-bundle.min.css?v=' . version('short')) }}"
        type="text/css">
    <link rel="stylesheet" href="{{ asset('public/css//third_party/vue-html-editor.css?v=' . version('short')) }}"
        type="text/css">
    <link rel="stylesheet" href="{{ asset('public/css/element.css?v=' . version('short')) }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('public/css/app.css?v=' . version('short')) }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('public/css/scrollbar.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('public/css/marketplace/market.css') }}" type="text/css">

    <style>
        @font-face {
            font-family: 'saudi_riyal_symbol';
            src: url('{{ asset('public/saudi_riyal_symbol-regular.ttf') }}') format('truetype');
            font-weight: normal;
            font-style: normal;
            font-display: swap;
        }

        #SiteNegativeCurrencyFormats {
            font-family: 'saudi_riyal_symbol', sans-serif !important;
        }

        input.v-money {
            font-family: 'saudi_riyal_symbol', sans-serif !important;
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

        @font-face {
        font-family: 'IBM Plex Sans';
        src: url('{{ asset('public/fonts/IBMPlexSans-Regular.ttf') }}') format('truetype');
        font-weight: normal;
        font-style: normal;
        font-display: swap;
        }

        @font-face {
            font-family: 'IBM Plex Sans Arabic';
            src: url('{{ asset('public/fonts/IBMPlexSansArabic-Regular.ttf') }}') format('truetype');
            font-weight: 400;
            font-style: normal;
            font-display: swap;
        }

        :dir(rtl) {
            font-family: 'IBM Plex Sans Arabic', sans-serif !important;
        }

        /* Preserve Material Icons font */
        .material-icons {
            font-family: 'Material Icons' !important;
        }

        .material-icons-outlined {
            font-family: 'Material Icons Outlined' !important;
        }

        .material-icons-round {
            font-family: 'Material Icons Round' !important;
        }

        .sar_symbol {
            font-family: 'saudi_riyal_symbol', sans-serif !important;
        }

        li.el-select-dropdown__item>span {
            font-family: 'saudi_riyal_symbol', sans-serif !important;
        }

        .el-input__inner {
            font-family: 'saudi_riyal_symbol', sans-serif !important;
        }

        [class*="el-icon-"],
        [class^="el-icon-"] {
            font-family: 'element-icons' !important;
        }

        .el-select__footer {
            font-family: 'Material Icons', sans-serif !important;
        }
    </style>

    @stack('css')

    @stack('stylesheet')

    @livewireStyles

    <script type="text/javascript">
        var url = '{{ url('/' . company_id()) }}';
        var app_url = '{{ config('app.url') }}';
        var aka_currency = {!! !empty($currency) ? $currency : 'false' !!};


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

    @stack('js')

    <script type="text/javascript">
        <!--
        window.Laravel = <?php echo json_encode([
            'csrfToken' => csrf_token(),
        ]); ?>;

        var flash_notification = {!! session()->has('flash_notification') ? json_encode(session()->get('flash_notification')) : 'false' !!};
        //
        -->
    </script>

    <!-- Hotjar Tracking Code for https://acc.stage.silkysystems.com -->
    <script>
        (function(h, o, t, j, a, r) {
            h.hj = h.hj || function() {
                (h.hj.q = h.hj.q || []).push(arguments)
            };
            h._hjSettings = {
                hjid: 3704586,
                hjsv: 6
            };
            a = o.getElementsByTagName('head')[0];
            r = o.createElement('script');
            r.async = 1;
            r.src = t + h._hjSettings.hjid + j + h._hjSettings.hjsv;
            a.appendChild(r);
        })(window, document, 'https://static.hotjar.com/c/hotjar-', '.js?sv=');
    </script>


    {{ session()->forget('flash_notification') }}

    @stack('scripts')

    @stack('head_end')
</head>
