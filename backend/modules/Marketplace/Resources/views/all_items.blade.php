<x-marketplace::layout>
    <x-slot name="title">
        {{$title}}
    </x-slot>

    <x-slot name="content">

        <all_items />
    </x-slot>

    <x-script file="marketplace/items" />

</x-marketplace::layout>
