<x-layouts.print>
    <x-slot name="title">
        {{ trans('vendor-statement::general.vendors_statement', ['name' => $vendor->name]) }}
    </x-slot>

    <x-slot name="content">
        <link rel="stylesheet" href="{{ asset('public/css/app.css?v=' . version('short')) }}" type="text/css">
        <x-vendor-statement::template :vendor="$vendor" :date-until="$dateUntil" :date-from="$dateFrom"/>
    </x-slot>

</x-layouts.print>
