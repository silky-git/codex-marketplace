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
    var company_currency_code = '{{ setting("default.currency") }}';
    // var td = document.querySelector(".test");
    // td.style.border = "1px solid #000000";
    var icons = document.getElementsByClassName("material-icons");
    for (var icon = 0; icon < icons.length; icon++) {
        icons[icon].style.display = "none";
    };

    var table = document.querySelectorAll("table:not(.invoiceTable)");
    for (var t = 0; t < table.length; t++)
    {
        table[t].style.margin = "5px";
        var trs = table[t].getElementsByTagName("tr");
        var tds = null;

        for (var i=0; i<trs.length; i++)
        {
            tds = trs[i].getElementsByTagName("td");
            ths = trs[i].getElementsByTagName("th");
            var a = null;
            var b = null;
            for (var n=0; n<tds.length;n++)
            {
                a = tds[n].getElementsByTagName("a");
                b = tds[n].getElementsByTagName("button");
                tds[n].style.border = "1px solid ";
                tds[n].style.borderColor = "rgb(223 223 223)"
                for (var e=0; e<a.length; e++) {
                    a[e].style.color = "#000000";
                    a[e].style.textDecoration = "none";
                    a[e].style.border = "none";
                }
                for (var k=0; k<b.length; k++) {
                    b[k].style.display = "none";
                }
            };
            for (var n=0; n<ths.length;n++)
            {
                b = ths[n].getElementsByTagName("button");
                ths[n].style.border = "1px solid rgb(223 223 223)";
                for (var k=0; k<b.length; k++) {
                    b[k].style.display = "none";
                }
            }
        }
    }

</script>

@stack('scripts_start')

@apexchartsScripts

@stack('charts')

@stack('body_css')

@stack('body_stylesheet')

@stack('body_js')

@stack('body_scripts')

@livewireScripts

<!-- Livewire -->
<script type="text/javascript">
    window.livewire_app_url = {{ company_id() }};
</script>

@stack('scripts_end')
