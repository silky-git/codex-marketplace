<x-layouts.admin>
    <x-slot name="title"></x-slot>

    <x-slot name="content">


        <div id="reports">
            <noscript>
                <p>Please enable JavaScript to use this application.</p>
            </noscript>

            <App> </App>
        </div>

    </x-slot>
    <x-script folder="reports" file="main" />
</x-layouts.admin>
