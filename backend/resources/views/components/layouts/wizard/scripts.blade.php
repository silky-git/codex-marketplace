@stack('scripts_start')
    <!-- Core -->
    <script src="{{ asset('public/vendor/js-cookie/js.cookie.js') }}"></script>


<!-- Matomo -->

<script>
  var _paq = window._paq = window._paq || [];
  /* tracker methods like "setCustomDimension" should be called before "trackPageView" */
  _paq.push(['trackPageView']);
  _paq.push(['enableLinkTracking']);
  (function() {
    var u="//matomo.silky.systems/";
    _paq.push(['setTrackerUrl', u+'matomo.php']);
    _paq.push(['setSiteId', '4']);
    var d=document, g=d.createElement('script'), s=d.getElementsByTagName('script')[0];
    g.async=true; g.src=u+'matomo.js'; s.parentNode.insertBefore(g,s);
  })();
</script>
<!-- End Matomo Code -->

    <script type="text/javascript">
        var wizard_translations = {!! json_encode($translations) !!};
        var wizard_company = {!! json_encode($company) !!};
        var wizard_countries = {!! json_encode(trans('countries')) !!};
        var wizard_categories = {!! json_encode($categories) !!};
        var wizard_main_company_category = {!! json_encode($main_company_category) !!};
        var wizard_currencies = {!! json_encode($currencies) !!};
        var wizard_currency_codes = {!! json_encode($currency_codes) !!};
        var wizard_taxes = {!! json_encode($taxes) !!};
        var wizard_modules = {!! json_encode($modules) !!};
    </script>

    <script src="{{ asset('public/js/wizard/wizard.min.js?v=' . version('short')) }}"></script>

    @stack('body_css')

    @stack('body_stylesheet')

    @stack('body_js')

    @stack('body_scripts')

    @livewireScripts
@stack('scripts_end')
