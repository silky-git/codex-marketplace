<x-marketplace::layout>
    <x-slot name="title">
        {{ $title }}
    </x-slot>
    <x-slot name="content">
        <product is-vendor="{{ isVendor() }}" />
    </x-slot>

    <x-script file="marketplace/product" />

</x-marketplace::layout>
