<x-marketplace::layout>
    <x-slot name="title">
        {{$title}}
    </x-slot>

    <x-slot name="content">

        <orders />
    </x-slot>

    <x-script file="marketplace/orders" />

</x-marketplace::layout>
