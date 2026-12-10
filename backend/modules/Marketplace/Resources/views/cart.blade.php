<x-marketplace::layout>
    <x-slot name="title">
        {{$title}}
    </x-slot>

    <x-slot name="content">

        <cart />
    </x-slot>

    <x-script file="marketplace/cart" />

</x-marketplace::layout>
