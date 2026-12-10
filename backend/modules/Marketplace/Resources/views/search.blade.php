<x-marketplace::layout>
    <x-slot name="title">
        {{$title}}
    </x-slot>

    <x-slot name="content">

        <search />
    </x-slot>

    <x-script file="marketplace/search" />

</x-marketplace::layout>
