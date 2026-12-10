@stack('footer_start')
    <footer class="footer">
        <div class="flex flex-col sm:flex-row items-center justify-between text-sm font-light ">
            <div class="font-bold text-schemePrimary-blue">
                {{ trans('footer.powered') }}:
                <a href="{{ trans('footer.link') }}"  target="_blank">{{ trans('footer.software') }}</a>
                &nbsp;<span class="material-icons align-middle text-black-300">code</span>&nbsp;
                {{ trans('footer.version') }}
            </div>
        </div>
    </footer>
@stack('footer_end')

{{-- @push("scripts_end")
<script>
    window.onUsersnapCXLoad = function(api) {
      api.init();
    }
    var script = document.createElement('script');
    script.defer = 1;
    script.src = 'https://widget.usersnap.com/global/load/b1df7c5c-5039-40d8-ad67-e695814f6f56?onload=onUsersnapCXLoad';
    document.getElementsByTagName('head')[0].appendChild(script);
  </script>
@endpush --}}
