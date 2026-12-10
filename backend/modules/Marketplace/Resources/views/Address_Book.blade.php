<x-marketplace::layout>
    <x-slot name="title">
        {{$title}}
    </x-slot>

    <x-slot name="content">

        <addressbook />
    </x-slot>

    <x-script file="marketplace/addressbook" />

</x-marketplace::layout>
