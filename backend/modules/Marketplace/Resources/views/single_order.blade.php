<x-marketplace::layout>
    <x-slot name="title">
        {{$title}}
    </x-slot>

    <x-slot name="content">

        <order />
    </x-slot>

    <x-script file="marketplace/order" />

</x-marketplace::layout>
