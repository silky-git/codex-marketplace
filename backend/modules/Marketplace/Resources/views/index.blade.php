<x-marketplace::layout>
    <x-slot name="title">
        {{ $title }}
    </x-slot>

    <x-slot name="content">
        <home />
    </x-slot>

    <x-script file="marketplace/home" />

</x-marketplace::layout>
