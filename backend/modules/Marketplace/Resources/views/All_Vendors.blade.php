<x-marketplace::layout>
    <x-slot name="title">
        {{ $title }}
    </x-slot>

    <x-slot name="content">
        <vendors />
    </x-slot>

    <x-script file="marketplace/vendors" />

</x-marketplace::layout>
