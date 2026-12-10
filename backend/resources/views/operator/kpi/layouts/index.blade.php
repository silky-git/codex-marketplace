<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">


<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8; charset=ISO-8859-1" />
    <meta http-equiv="cache-control" content="no-store" />
    <meta name="user" content="{{ operator()->name }}">
    <title>{{ trans('kpi.name') }} - {{ operator()->name }}</title>

    <base href="{{ config('app.url') . '/' }}">

    <!-- Favicon -->
    @if ($custom_icon = setting('white-label.icon', false))
        <link rel="icon" href="{{ asset(route('uploads.get', $custom_icon)) }}" type="image/png">
    @else
        <link rel="icon" href="{{ asset('public/img/favicon.ico') }}" type="image/png">
    @endif

    <!--Icons-->
    <link rel="stylesheet" href="{{ asset('public/css/fonts/material-icons/style.css?v=' . version('short')) }}"
        type="text/css">

    <!-- Font -->
    <link rel="stylesheet" href="{{ asset('public/vendor/quicksand/css/quicksand.css?v=' . version('short')) }}"
        type="text/css">

    <!-- Css -->
    <link rel="stylesheet" href="{{ asset('public/css/element.css?v=' . version('short')) }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('public/css/app.css') }}" type="text/css">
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
    <script type="text/javascript">
        var url = '{{ url('/' . company_id()) }}';
        var app_url = '{{ config('app.url') }}';
    </script>

    <script type="text/javascript">
        window.Laravel = <?php echo json_encode([
            'csrfToken' => csrf_token(),
        ]); ?>;
        // window.company_id = {{ company_id() }};
        window.business_categories = {!! json_encode([
            trans('general.company_categories.Accessories'),
            trans('general.company_categories.Cosmetics'),
            trans('general.company_categories.Handmade_Craft'),
            trans('general.company_categories.Photography'),
            trans('general.company_categories.Non_Profit'),
            trans('general.company_categories.Gold_Jewelery'),
            trans('general.company_categories.Abaya_Clothing'),
            trans('general.company_categories.Chocolate'),
            trans('general.company_categories.Gift_Shop'),
            trans('general.company_categories.Perfume'),
            trans('general.company_categories.Clothing'),
            trans('general.company_categories.Fashion'),
            trans('general.company_categories.Supermarket'),
            trans('general.company_categories.Farmers_Honey'),
            trans('general.company_categories.Fruit_Market'),
            trans('general.company_categories.Soap'),
            trans('general.company_categories.Calighraphy'),
            trans('general.company_categories.Tea_Shop'),
            trans('general.company_categories.Jewelery'),
            trans('general.company_categories.Dates_and_honey'),
            trans('general.company_categories.Kids_Clothing'),
            trans('general.company_categories.Shoes_Clothing'),
            trans('general.company_categories.Resturant'),
            trans('general.company_categories.coffee'),
            trans('general.company_categories.Other'),
        ]) !!};
    </script>

    {{ session()->forget('flash_notification') }}

</head>

<body class="g-sidenav-hidden bg-body overflow-overlay">
    <div id="kpi">

        <App company-name="KPI" user-name="{{ operator()->name }}" company-id="1"
            currentlang="{{ app()->getLocale() }}"></App>

    </div>

    @php
    function generateDynamicVersion() {
         $timestamp = time();
         $version =   date('YmdHis', $timestamp);
         return $version;
    }
@endphp
    <script src="{{ asset('public/js/kpi/main.min.js?v=' . generateDynamicVersion('pos')) }}"></script>

</body>

</html>
