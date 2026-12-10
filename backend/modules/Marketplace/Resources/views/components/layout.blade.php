<!DOCTYPE html>

<html dir="{{ language()->direction() }}" lang="{{ app()->getLocale() }}">
<x-layouts.admin.head>
    @if (!empty($metaTitle))
        <x-slot name="metaTitle">
            {!! !empty($metaTitle->attributes->has('title')) ? $metaTitle->attributes->get('title') : $metaTitle !!}
        </x-slot>
    @endif

    <x-slot name="title">
        {!! !empty($title->attributes->has('title')) ? $title->attributes->get('title') : $title !!}
    </x-slot>
</x-layouts.admin.head>

@mobile

    <body class="g-sidenav-hidden bg-body">
    @elsemobile

        <body class="g-sidenav-show bg-body">
        @endmobile

        @stack('body_start')


        <div class="transition-all ease-in-out main-content" id="panel">
            <div id="main-body">
                <div>
                    <x-marketplace::header isVendor="{{ isVendor() }}" />

                    <x-layouts.admin.content>


                        {!! $content !!}
                    </x-layouts.admin.content>

                    <x-marketplace::footer />
                </div>
            </div>
        </div>

        @stack('body_end')

        <x-layouts.admin.market-scripts />
    </body>

</html>
