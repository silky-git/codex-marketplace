@stack('footer_start')
    <footer class="m-footer">
        <div class="flex footer_sec items-center justify-center   text-sm font-light sm:flex-row  py-2">
            <img class="h-9" src="{{ asset('public\images\footer.png') }}" alt="logo">
        </div>
    </footer>
@stack('footer_end')

@push("scripts_end")
<script>
    window.onUsersnapCXLoad = function(api) {
      api.init();
    }
    var script = document.createElement('script');
    script.defer = 1;
    script.src = 'https://widget.usersnap.com/global/load/b1df7c5c-5039-40d8-ad67-e695814f6f56?onload=onUsersnapCXLoad';
    document.getElementsByTagName('head')[0].appendChild(script);
  </script>
@endpush
