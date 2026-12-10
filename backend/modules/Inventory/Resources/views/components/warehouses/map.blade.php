@props([
    'initialCoordinates'
])
@php
    $initialCoordinates = $initialCoordinates ?? [24.7136, 46.6753, 10];
@endphp
<div>
    <x-form.group.text name="coverage_rang" id="coverage_rang" label="{{ trans('general.coverage_rang') }}" not-required />
    <x-form.group.text name="latitude" id="latitude" label="{{ trans('general.latitude') }}" not-required />
    <x-form.group.text name="longitude" id="longitude" label="{{ trans('general.longitude') }}" not-required />
</div>
<x-form.group.text class="controls form-control w-25" name="search_address" id="search_address" @change="onAddressSearchChange" label="{{ trans('general.search_address') }}" not-required />


<div id="map" style="height: 500px;width: 100%;"></div>


@push('scripts')
    <script
            src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAP_API_KEY') }}&libraries=places">
    </script>
    <script>
        window.initialCoordinates = {!! json_encode($initialCoordinates) !!}
    </script>
@endpush
