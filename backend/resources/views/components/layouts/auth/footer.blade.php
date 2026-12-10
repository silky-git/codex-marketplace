@stack('footer_start')
<footer class="footer flex justify-center">
    @stack('links')
    <div class="absolute bottom-10 text-center text-sm font-light">
        {{ trans('footer.powered_by') }}  <a href="{{ trans('footer.link') }}" class="text-schemePrimary-blue ml-1" target="_blank">{{ trans('footer.company') }}</a>
    </div>
</footer>
@stack('footer_end')
