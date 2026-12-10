@props(['title'])

<head>
    @stack('head_start')

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8; charset=ISO-8859-1" />

    <meta name="robots" content="noindex, nofollow">
    <meta name="googlebot" content="noindex">

    <title>{!! $title !!} - @setting('company.name')</title>

    <base href="{{ config('app.url') . '/' }}">

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('public/img/favicon.ico') }}" type="image/png">

    <!-- Css -->
    <link rel="stylesheet" href="{{ asset('public/css/print.css') }}" type="text/css">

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

    @if (isset($currency_style) && $currency_style && in_array(app()->getLocale(), ['zh-CN', 'ja-JP', 'zh-TW']))
        <style type="text/css">
            @font-face {
                font-family: 'Firefly Sung';
                font-weight: 'normal';
                src: url('{{ asset('/public/css/fonts/firefly_sung_normal.ttf') }}') format("truetype");
            }

            * {
                font-family: 'Firefly Sung', sans-serif !important;
            }

            @media print {
                body {
                    transform: scale(.5);
                }
            }
        </style>
    @else
        <style type="text/css">
            * {
                font-family: DejaVu Sans, sans-serif !important;
            }
        </style>
    @endif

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

    @stack('css')

    @stack('stylesheet')

    @livewireStyles

    @stack('js')

    @stack('scripts')

    @stack('head_end')
</head>
