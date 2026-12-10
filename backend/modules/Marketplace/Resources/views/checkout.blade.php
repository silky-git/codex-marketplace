<x-marketplace::layout>
    <x-slot name="title">
        {{$title}}
    </x-slot>

    <x-slot name="content">

        <checkout />
    </x-slot>

    <x-script file="marketplace/checkout" />

</x-marketplace::layout>
