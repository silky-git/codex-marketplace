<x-marketplace::layout>
    <x-slot name="title">
        {{$title}}
    </x-slot>

    <x-slot name="content">

        <category />
    </x-slot>

    <x-script file="marketplace/category" />

</x-marketplace::layout>
