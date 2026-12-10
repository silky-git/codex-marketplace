<x-marketplace::layout>
    <x-slot name="title">
        {{ $title }}
    </x-slot>

    <x-slot name="content">
        <vendor />
    </x-slot>

    <x-script file="marketplace/vendor" />

</x-marketplace::layout>
