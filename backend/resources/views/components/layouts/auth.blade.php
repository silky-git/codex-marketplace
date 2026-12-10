<!DOCTYPE html>
<html dir="{{ language()->direction() }}" lang="{{ app()->getLocale() }}">
    <x-layouts.auth.head>
        <x-slot name="title">
            {!! !empty($title->attributes->has('title')) ? $title->attributes->get('title') : $title !!}
        </x-slot>
    </x-layouts.auth.head>

    @mobile
    <body class="g-sidenav-hidden">
    @elsemobile
    <body class="g-sidenav-show">
    @endmobile

        @stack('body_start')

        <div id="app" class="bg-no-repeat bg-cover bg-center">
            <div class="w-full">
                {{-- <x-layouts.auth.slider>
                    {!! $slider ?? '' !!}
                </x-layouts.auth.slider> --}}

                <x-layouts.auth.content>
                    {!! $content !!}
                </x-layouts.auth.content>
            </div>
        </div>

        @stack('body_end')

        <x-layouts.auth.scripts />
    </body>
</html>
