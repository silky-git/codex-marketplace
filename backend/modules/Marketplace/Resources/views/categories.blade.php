<x-marketplace::layout>
    <x-slot name="title">
        {{$title}}
    </x-slot>

    <x-slot name="content">

        <categories />
    </x-slot>

    <x-script file="marketplace/categories" />

</x-marketplace::layout>
